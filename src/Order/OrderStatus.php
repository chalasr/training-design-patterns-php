<?php

namespace Pronto\Order;

enum OrderStatus: string
{
    case Placed = 'validée';
    case InOven = 'au four';
    case OutForDelivery = 'en livraison';
    case Delivered = 'livrée';

    public function next(): self
    {
        return match ($this) {
            self::Placed => self::InOven,
            self::InOven => self::OutForDelivery,
            self::OutForDelivery, self::Delivered => self::Delivered,
        };
    }
}
