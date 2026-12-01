<?php

namespace Pronto\Intake;

use Pronto\Menu\Menu;
use Pronto\Order\Customer;
use Pronto\Order\OrderLine;

final class KioskReader implements OrderReader
{
    public function read(mixed $payload): ReceivedOrder
    {
        $lines = [];
        foreach (array_count_values($payload['pizzas']) as $name => $quantity) {
            $lines[] = new OrderLine(Menu::pizza($name), $quantity);
        }

        return new ReceivedOrder(new Customer('Client borne', $payload['phone'], 'FR'), $lines);
    }
}
