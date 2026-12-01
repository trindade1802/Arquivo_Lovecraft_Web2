<?php

declare(strict_types=1);

function banco(): PDO
{
    static $pdo;

    if ($pdo === null) {
        $host = config('DB_HOST', '127.0.0.1');
        $porta = config('DB_PORT', '3306');
        $nome = config('DB_NAME', 'lovecraft_web2');
        $pdo = new PDO(
            "mysql:host={$host};port={$porta};dbname={$nome};charset=utf8mb4",
            config('DB_USER', 'root'),
            config('DB_PASSWORD'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    return $pdo;
}

function consultar(string $sql, array $params = []): PDOStatement
{
    $stmt = banco()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
