<?php
namespace App\Controller;

use App\Core\{Auth, Config, Database, Request, Response, Security, Session, View};
use PDO;

final class DocumentController
{
    public static function index(\App\Core\Request $request): void
    {
        if (!Auth::check()) { Response::redirect('/login'); }
        $config = \App\Core\Config::load(BASE_PATH . '/config/config.php');
        $pdo = \App\Core\Database::getConnection($config);
        $q = trim((string)$request->query('q', ''));
        if ($q !== '') {
            $like = '%' . $q . '%';
            $stmt = $pdo->prepare('SELECT d.id, d.title, d.filename, d.mime_type, d.size_bytes, d.version, d.created_at, u.name as owner_name FROM documents d JOIN users u ON u.id = d.owner_id WHERE d.title LIKE :q OR d.mime_type LIKE :q OR u.name LIKE :q ORDER BY d.created_at DESC LIMIT 100');
            $stmt->execute([':q' => $like]);
        } else {
            $stmt = $pdo->query('SELECT d.id, d.title, d.filename, d.mime_type, d.size_bytes, d.version, d.created_at, u.name as owner_name FROM documents d JOIN users u ON u.id = d.owner_id ORDER BY d.created_at DESC LIMIT 100');
        }
        $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);
        View::render('documents/index.php', [
            'title' => 'Documents',
            'documents' => $documents,
            'user' => Auth::user(),
            'q' => $q,
        ]);
    }

    public static function upload(Request $request): void
    {
        if (!Auth::check()) { Response::redirect('/login'); }
        if (!Security::validateCsrfToken($request->csrf())) { Session::flash('error', 'Invalid CSRF token.'); Response::redirect('/documents'); }

        $file = $request->file('document');
        $title = trim((string)$request->input('title'));

        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Please select a file.');
            Response::redirect('/documents');
        }

        $originalName = $file['name'] ?? 'upload.bin';
        $safeOriginal = Security::sanitizeFilename($originalName);
        $tmpPath = $file['tmp_name'];
        $mime = mime_content_type($tmpPath) ?: 'application/octet-stream';
        $size = (int) ($file['size'] ?? 0);

        $storageDir = BASE_PATH . '/storage/uploads';
        if (!is_dir($storageDir)) { mkdir($storageDir, 0775, true); }

        $storedName = bin2hex(random_bytes(16)) . '_' . $safeOriginal;
        $destPath = $storageDir . '/' . $storedName;
        if (!move_uploaded_file($tmpPath, $destPath)) {
            Session::flash('error', 'Failed to save file.');
            Response::redirect('/documents');
        }

        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);

        // Insert or version bump if title already exists
        $pdo->beginTransaction();
        try {
            $user = Auth::user();
            $stmt = $pdo->prepare('SELECT id, version FROM documents WHERE title = :title ORDER BY version DESC LIMIT 1');
            $stmt->execute([':title' => $title]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);
            $version = $existing ? ((int)$existing['version'] + 1) : 1;

            $stmt = $pdo->prepare('INSERT INTO documents (title, filename, mime_type, size_bytes, version, owner_id) VALUES (:title, :filename, :mime, :size, :version, :owner_id)');
            $stmt->execute([
                ':title' => $title ?: $safeOriginal,
                ':filename' => $storedName,
                ':mime' => $mime,
                ':size' => $size,
                ':version' => $version,
                ':owner_id' => $user['id'],
            ]);

            $docId = (int)$pdo->lastInsertId();
            $stmt = $pdo->prepare('INSERT INTO audit_log (user_id, action, entity, entity_id, meta) VALUES (:user_id, :action, :entity, :entity_id, :meta)');
            $stmt->execute([
                ':user_id' => $user['id'],
                ':action' => 'upload',
                ':entity' => 'document',
                ':entity_id' => $docId,
                ':meta' => json_encode(['filename' => $safeOriginal, 'stored' => $storedName, 'mime' => $mime, 'size' => $size]),
            ]);

            $pdo->commit();
            Session::flash('success', 'Document uploaded.');
        } catch (\Throwable $e) {
            $pdo->rollBack();
            @unlink($destPath);
            Session::flash('error', 'Upload failed.');
        }

        Response::redirect('/documents');
    }

    public static function download(Request $request): void
    {
        if (!Auth::check()) { Response::redirect('/login'); }
        $id = (int)($request->query('id') ?? 0);
        $config = Config::load(BASE_PATH . '/config/config.php');
        $pdo = Database::getConnection($config);
        $stmt = $pdo->prepare('SELECT title, filename, mime_type FROM documents WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$doc) { http_response_code(404); echo 'Not found'; return; }
        $path = BASE_PATH . '/storage/uploads/' . $doc['filename'];
        if (!is_file($path)) { http_response_code(404); echo 'File missing'; return; }
        // Audit log download
        try {
            $user = Auth::user();
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $stmt = $pdo->prepare('INSERT INTO audit_log (user_id, action, entity, entity_id, meta) VALUES (:user_id, :action, :entity, :entity_id, :meta)');
            $stmt->execute([
                ':user_id' => $user['id'],
                ':action' => 'download',
                ':entity' => 'document',
                ':entity_id' => $id,
                ':meta' => json_encode(['title' => $doc['title'], 'filename' => $doc['filename'], 'ip' => $ip, 'ua' => $ua]),
            ]);
        } catch (\Throwable $e) {
            // ignore audit failures
        }
        header('Content-Type: ' . $doc['mime_type']);
        header('Content-Disposition: attachment; filename="' . basename($doc['filename']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}
