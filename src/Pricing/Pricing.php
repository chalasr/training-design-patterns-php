<?php

namespace Pronto\Pricing;

use Pronto\Order\Order;

final class Pricing
{
    public const int DELIVERY_FEE = 250;
    public const int FREE_DELIVERY_FROM = 2500;

    public static function computeTotal(Order $order): Total
    {
        $subtotal = $order->subtotal();
        $discount = null === $order->promoCode ? 0 : self::promotion($order->promoCode)->discount($order);
        $deliveryFee = $subtotal - $discount >= self::FREE_DELIVERY_FROM ? 0 : self::DELIVERY_FEE;

        return new Total($subtotal, $discount, $deliveryFee);
    }

    private static function promotion(string $code): Promotion
    {
        return match ($code) {
            'ETUDIANT' => new StudentDiscount(20),
            'HAPPYHOUR' => new HappyHour(10, 18),
            '3POUR2' => new ThreeForTwo(),
            'MARDI' => new TuesdayDeal(200),
            default => throw new PromotionRefused("Code inconnu : $code"),
        };
    }
}
