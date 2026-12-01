<?php

namespace Pronto;

final class Database
{
    private static ?self $instance = null;

    public readonly \PDO $connection;

    public function __construct(string $path)
    {
        $this->connection = new \PDO('sqlite:'.$path, options: [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
        $this->connection->exec('CREATE TABLE IF NOT EXISTS orders (number INTEGER PRIMARY KEY AUTOINCREMENT, data BLOB NOT NULL)');
    }

    public static function instance(): self
    {
        return self::$instance ??= new self($_ENV['PRONTO_DATABASE'] ?? ':memory:');
    }

    /**
     * Pour les tests uniquement.
     */
    public static function resetInstance(): void
    {
        self::$instance = null;
    }
}
