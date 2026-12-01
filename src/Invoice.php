<?php

namespace Pronto;

use Pronto\Order\Order;
use Pronto\Pricing\Pricing;

final class Invoice
{
    public static function euros(int $cents): string
    {
        return sprintf('%d,%02d €', intdiv($cents, 100), $cents % 100);
    }

    public static function render(Order $order): string
    {
        $total = Pricing::computeTotal($order);
        if ('FR' === $order->customer->country) {
            $header = 'Pronto France SAS - 12 rue de la Pâte, 75011 Paris';
            $vatRate = 10;
        } elseif ('BE' === $order->customer->country) {
            $header = 'Pronto Belgique SRL - 4 rue de la Mozzarella, 1000 Bruxelles';
            $vatRate = 6;
        } else {
            throw new \InvalidArgumentException("Pays non desservi : {$order->customer->country}");
        }

        $vat = intdiv($total->amount() * $vatRate, 100 + $vatRate);
        $lines = [$header, "Commande n° {$order->number}"];
        foreach ($order->lines as $line) {
            $lines[] = "{$line->quantity} x {$line->pizza->name} : ".self::euros($line->total());
        }
        if ($total->discount) {
            $lines[] = "Remise {$order->promoCode} : -".self::euros($total->discount);
        }
        $lines[] = 'Livraison : '.self::euros($total->deliveryFee);
        $lines[] = 'Total TTC : '.self::euros($total->amount())." (dont TVA $vatRate % : ".self::euros($vat).')';

        return implode("\n", $lines);
    }
}
