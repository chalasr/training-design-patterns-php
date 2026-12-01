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
        $discount = 0;
        if (null === $order->promoCode) {
            $discount = 0;
        } elseif ('ETUDIANT' === $order->promoCode) {
            if (!$order->customer->isStudent) {
                throw new PromotionRefused('Code réservé aux étudiants');
            }
            $discount = intdiv($subtotal * 20, 100);
        } elseif ('HAPPYHOUR' === $order->promoCode) {
            if ('18' === $order->placedAt->format('H')) {
                $discount = intdiv($subtotal * 10, 100);
            }
        } elseif ('3POUR2' === $order->promoCode) {
            $prices = [];
            foreach ($order->lines as $line) {
                for ($i = 0; $i < $line->quantity; ++$i) {
                    $prices[] = $line->pizza->price;
                }
            }
            sort($prices);
            $discount = array_sum(array_slice($prices, 0, intdiv(count($prices), 3)));
        } else {
            throw new PromotionRefused("Code inconnu : {$order->promoCode}");
        }

        $deliveryFee = $subtotal - $discount >= self::FREE_DELIVERY_FROM ? 0 : self::DELIVERY_FEE;

        return new Total($subtotal, $discount, $deliveryFee);
    }
}
