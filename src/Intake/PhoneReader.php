<?php

namespace Pronto\Intake;

use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\OrderLine;

final class PhoneReader implements OrderReader
{
    public function read(mixed $payload): ReceivedOrder
    {
        // Saisie de l'employé : "Alice;+33612345678;FR" puis une ligne par pizza, "2 reine"
        $rows = array_map('trim', explode("\n", trim($payload)));
        [$name, $phone, $country] = explode(';', array_shift($rows));
        $customer = new Customer($name, $phone, $country);
        $lines = [];
        foreach ($rows as $row) {
            [$quantity, $pizzaName] = explode(' ', $row, 2);
            $lines[] = new OrderLine(Menu::pizza($pizzaName), (int) $quantity);
        }
        $promoCode = null;

        return new ReceivedOrder($customer, $lines, $promoCode);
    }
}
