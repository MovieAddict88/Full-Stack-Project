<?php
require __DIR__ . '/../public/index.php';

use App\Core\Database;

$email = $argv[1] ?? null;
$name = $argv[2] ?? 'Administrator';
$password = $argv[3] ?? null;

if (!$email || !$password) {
    fwrite(STDERR, "Usage: php scripts/create_admin.php <email> <name> <password>\n");
    exit(1);
}

$pdo = Database::getConnection();
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    fwrite(STDERR, "User already exists.\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, \"admin\")');
$insert->execute([$name, $email, $hash]);

echo "Admin user created.\n";
