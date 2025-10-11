<?php
namespace App\Models;

class Car extends BaseModel
{
    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM cars WHERE is_active = 1 ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM cars WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
