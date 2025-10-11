<?php
declare(strict_types=1);

define('BASE_PATH', realpath(__DIR__ . '/..'));
require BASE_PATH . '/src/bootstrap.php';

use App\Core\{Config, Database, Security};
use PDO;

$config = Config::load(BASE_PATH . '/config/config.php');
$pdo = Database::getConnection($config);

$sql = file_get_contents(BASE_PATH . '/sql/001_init.sql');
$pdo->exec($sql);

echo "Database schema created.\n";

$adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
$adminPassword = getenv('ADMIN_PASSWORD') ?: 'ChangeMe123!';
$hash = Security::hashPassword($adminPassword);

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute([':email' => $adminEmail]);
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)');
    $stmt->execute([
        ':name' => 'Administrator',
        ':email' => $adminEmail,
        ':hash' => $hash,
        ':role' => 'admin',
    ]);
    echo "Admin user created: {$adminEmail}\n";
} else {
    echo "Admin user already exists.\n";
}
