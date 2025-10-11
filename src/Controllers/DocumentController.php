<?php
namespace App\Controllers;

use App\Core\Security;
use App\Core\Session;
use App\Core\Config;
use App\Core\Database;

final class DocumentController extends BaseController
{
    public function upload(): void
    {
        $this->requireAuth();
        if (!Security::verifyCsrf($_POST['_csrf'] ?? null)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('danger', 'No file uploaded or upload error.');
            header('Location: /documents');
            return;
        }

        $originalName = $_FILES['document']['name'];
        $safeName = Security::sanitizeFilename($originalName);
        $tmpPath = $_FILES['document']['tmp_name'];

        $ext = pathinfo($safeName, PATHINFO_EXTENSION);
        $storedName = bin2hex(random_bytes(16)) . ($ext ? ".{$ext}" : '');
        $uploadDir = rtrim(Config::get('app.upload_dir'), '/');
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
        $destPath = $uploadDir . '/' . $storedName;

        if (!move_uploaded_file($tmpPath, $destPath)) {
            Session::flash('danger', 'Could not store uploaded file.');
            header('Location: /documents');
            return;
        }

        $pdo = Database::getConnection();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO documents (original_name, stored_name, mime_type, size_bytes, uploaded_by) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([
                $safeName,
                $storedName,
                mime_content_type($destPath) ?: 'application/octet-stream',
                filesize($destPath),
                Session::user()['id'] ?? null,
            ]);
            $documentId = (int)$pdo->lastInsertId();

            $stmt2 = $pdo->prepare('INSERT INTO document_versions (document_id, version_number, stored_name) VALUES (?, ?, ?)');
            $stmt2->execute([$documentId, 1, $storedName]);
            $pdo->commit();
            Session::flash('success', 'Document uploaded successfully.');
        } catch (\Throwable $e) {
            $pdo->rollBack();
            @unlink($destPath);
            Session::flash('danger', 'Failed to save document metadata.');
        }

        header('Location: /documents');
    }
}
