<?php

namespace Pronto;

use Pronto\Notification\Notifications;
use Pronto\Order\Order;
use Pronto\Order\OrderStatus;
use Pronto\Pricing\Pricing;

final class OrderService
{
    private OrderRepository $orders;

    public function __construct()
    {
        $this->orders = new OrderRepository();
    }

    public function place(Order $order): Order
    {
        Pricing::computeTotal($order);
        $this->orders->add($order);
        Notifications::$kitchenScreen->display("#{$order->number} : {$order->pizzaCount()} pizza(s)");
        Notifications::sendSms($order->customer->phone, "Pronto : commande n° {$order->number} validée.", $order->customer->country);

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

        if (OrderStatus::InOven === $order->status) {
            Notifications::$kitchenScreen->display("#{$order->number} au four");
        }
        Notifications::sendSms($order->customer->phone, "Pronto : votre commande n° {$order->number} est {$order->status->value}.", $order->customer->country);
        if (OrderStatus::Delivered === $order->status) {
            Notifications::$loyalty->addPoints($order->customer->phone, intdiv(Pricing::computeTotal($order)->amount(), 100));
        }

        return $order;
    }
}
