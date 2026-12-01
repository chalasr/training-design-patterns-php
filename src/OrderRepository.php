<?php

namespace Pronto;

use Pronto\Order\Order;

final class OrderRepository
{
    public function add(Order $order): Order
    {
        $connection = Database::instance()->connection;
        $connection->exec("INSERT INTO orders (data) VALUES ('')");
        $order->number = (int) $connection->lastInsertId();
        $this->save($order);

        return $order;
    }

    public function save(Order $order): void
    {
        $statement = Database::instance()->connection->prepare('UPDATE orders SET data = ? WHERE number = ?');
        $statement->execute([serialize($order), $order->number]);
    }

    public function get(int $number): Order
    {
        $statement = Database::instance()->connection->prepare('SELECT data FROM orders WHERE number = ?');
        $statement->execute([$number]);
        $data = $statement->fetchColumn();
        if (false === $data) {
            throw new OrderNotFound("Commande inconnue : $number");
        }

        return unserialize($data);
    }

    public function count(): int
    {
        return (int) Database::instance()->connection->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }
}
