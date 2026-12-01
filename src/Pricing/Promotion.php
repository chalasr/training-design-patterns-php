<?php

namespace Pronto\Pricing;

use Pronto\Order\Order;

interface Promotion
{
    /**
     * @throws PromotionRefused
     */
    public function discount(Order $order): int;
}
