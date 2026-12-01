<?php

namespace Pronto;

use Pronto\Country\CountryKits;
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
        $formatter = CountryKits::for($order->customer->country)->createInvoiceFormatter();
        $header = $formatter->header();
        $vatRate = $formatter->vatRate();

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
