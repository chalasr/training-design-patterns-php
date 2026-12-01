<?php

namespace Pronto\Tracking;

use Pronto\Order\Order;

final readonly class OrderStatusChanged
{
    public function __construct(
        public Order $order,
    ) {
    }
}
