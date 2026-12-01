<?php

namespace Pronto;

use Pronto\Order\Order;
use Pronto\Order\OrderStatus;
use Pronto\Pricing\Pricing;
use Pronto\Tracking\OrderStatusChanged;
use Pronto\Tracking\Publisher;

final class OrderService
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly Publisher $publisher,
    ) {
    }

    public function place(Order $order): Order
    {
        Pricing::computeTotal($order);
        $this->orders->add($order);
        $this->publisher->notify(new OrderStatusChanged($order));

        return $order;
    }

    public function advance(int $number): Order
    {
        $order = $this->orders->get($number);
        if (OrderStatus::Delivered === $order->status) {
            throw new OrderAlreadyDelivered("Commande déjà livrée : $number");
        }
        $order->status = $order->status->next();
        $this->orders->save($order);
        $this->publisher->notify(new OrderStatusChanged($order));

        return $order;
    }
}
