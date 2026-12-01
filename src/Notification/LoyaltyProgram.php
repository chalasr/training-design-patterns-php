<?php

namespace Pronto\Notification;

final class LoyaltyProgram
{
    /** @var array<string, int> */
    public array $points = [];

    public function addPoints(string $phone, int $points): void
    {
        $this->points[$phone] = ($this->points[$phone] ?? 0) + $points;
    }
}
