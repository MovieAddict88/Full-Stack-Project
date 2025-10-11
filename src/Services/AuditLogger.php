<?php
namespace App\Services;

use App\Core\Database;
use App\Core\Session;

final class AuditLogger
{
    public static function log(string $action, ?string $entityType = null, ?int $entityId = null, array $meta = []): void
    {
        try {
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, meta) VALUES (?, ?, ?, ?, JSON_OBJECT())');
            // Fallback JSON serialization if JSON_OBJECT not desired
            $stmt->execute([
                Session::user()['id'] ?? null,
                $action,
                $entityType,
                $entityId,
            ]);
        } catch (\Throwable $e) {
            // Swallow to avoid breaking requests on audit failure
        }
    }
}
