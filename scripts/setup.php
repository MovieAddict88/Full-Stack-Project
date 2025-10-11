<?php
require __DIR__ . '/../public/index.php';

use App\Core\Database;

$pdo = Database::getConnection();
$sql = file_get_contents(__DIR__ . '/schema.sql');
$pdo->exec($sql);

echo "Database schema created.\n";
