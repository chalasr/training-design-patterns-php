<?php

namespace Pronto\Tracking;

use Pronto\Country\CountryKits;
use Pronto\Order\OrderStatus;

final class SmsNotifier
{
    public function __invoke(OrderStatusChanged $event): void
    {
        $order = $event->order;
        $message = OrderStatus::Placed === $order->status
            ? "Pronto : commande n° {$order->number} validée."
            : "Pronto : votre commande n° {$order->number} est {$order->status->value}.";
        CountryKits::for($order->customer->country)->createSmsGateway()->send($order->customer->phone, $message);
    }
}
