<?php

namespace Pronto\Tracking;

use Pronto\Notification\Notifications;
use Pronto\Order\OrderStatus;

final class KitchenDisplay
{
    public function __invoke(OrderStatusChanged $event): void
    {
        $order = $event->order;
        if (OrderStatus::Placed === $order->status) {
            Notifications::$kitchenScreen->display("#{$order->number} : {$order->pizzaCount()} pizza(s)");
        } elseif (OrderStatus::InOven === $order->status) {
            Notifications::$kitchenScreen->display("#{$order->number} au four");
        }
    }
}
