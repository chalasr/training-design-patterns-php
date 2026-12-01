<?php

namespace Pronto\Intake;

use Pronto\InvalidOrder;
use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\OrderLine;

final class PartnerReader implements OrderReader
{
    private const array PARTNER_SKUS = [
        'PZ-MARG' => 'margherita',
        'PZ-REINE' => 'reine',
        'PZ-4FROM' => 'quatre-fromages',
        'PZ-CALZ' => 'calzone',
    ];

    public function read(mixed $payload): ReceivedOrder
    {
        $customer = new Customer(
            $payload['client']['full_name'],
            $payload['client']['phone_number'],
            $payload['client']['country_code'],
        );
        $lines = [];
        foreach ($payload['order_lines'] as $line) {
            if (!isset(self::PARTNER_SKUS[$line['sku']])) {
                throw new InvalidOrder("Référence partenaire inconnue : {$line['sku']}");
            }
            $lines[] = new OrderLine(Menu::pizza(self::PARTNER_SKUS[$line['sku']]), $line['qty']);
        }
        $promoCode = $payload['voucher'] ?? null;

        return new ReceivedOrder($customer, $lines, $promoCode);
    }
}
