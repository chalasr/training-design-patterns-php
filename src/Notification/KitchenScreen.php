<?php

namespace Pronto\Notification;

final class KitchenScreen
{
    /** @var list<string> */
    public array $lines = [];

    public function display(string $text): void
    {
        $this->lines[] = $text;
    }
}
