<?php

namespace Pronto;

final class Database
{
    public readonly \PDO $connection;

    public function __construct(string $path)
    {
        $this->connection = new \PDO('sqlite:'.$path, options: [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
        $this->connection->exec('CREATE TABLE IF NOT EXISTS orders (number INTEGER PRIMARY KEY AUTOINCREMENT, data BLOB NOT NULL)');
    }
}
