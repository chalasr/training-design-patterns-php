<?php

namespace Pronto\Tracking;

use Pronto\Notification\Notifications;
use Pronto\Order\OrderStatus;
use Pronto\Pricing\Pricing;

final class LoyaltyRewarder
{
    public function __invoke(OrderStatusChanged $event): void
    {
        $order = $event->order;
        if (OrderStatus::Delivered === $order->status) {
            Notifications::$loyalty->addPoints($order->customer->phone, intdiv(Pricing::computeTotal($order)->amount(), 100));
        }
    }
}
