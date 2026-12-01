<?php

namespace Pronto\Notification;

final class CourierBoard
{
    /** @var list<string> */
    public array $lines = [];

    public function post(string $text): void
    {
        $this->lines[] = $text;
    }
}
