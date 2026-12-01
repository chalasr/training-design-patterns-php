<?php

namespace Pronto\Tracking;

use Pronto\Notification\Notifications;
use Pronto\Order\OrderStatus;

final class CourierDispatch
{
    public function __invoke(OrderStatusChanged $event): void
    {
        $order = $event->order;
        if (OrderStatus::OutForDelivery === $order->status) {
            Notifications::$courierBoard->post("#{$order->number} à livrer : {$order->customer->name}");
        }
    }
}
