<?php
namespace App\Models;

use PDO;

abstract class BaseModel
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = \App\Config\db();
    }
}
