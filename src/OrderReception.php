<?php

namespace Pronto;

use Pronto\Intake\KioskIntake;
use Pronto\Intake\PartnerIntake;
use Pronto\Intake\PhoneIntake;
use Pronto\Intake\WebIntake;
use Pronto\Order\Order;

final class OrderReception
{
    /** @var array<string, OrderIntake> */
    private array $intakes = [];

    public function __construct(WebIntake $web, PhoneIntake $phone, PartnerIntake $partner, KioskIntake $kiosk)
    {
        foreach ([$web, $phone, $partner, $kiosk] as $intake) {
            $this->intakes[$intake->channel()] = $intake;
        }
    }

    public function receive(string $channel, mixed $payload, \DateTimeImmutable $now): Order
    {
        if (!isset($this->intakes[$channel])) {
            throw new InvalidOrder("Canal inconnu : $channel");
        }

        return $this->intakes[$channel]->receive($payload, $now);
    }
}
