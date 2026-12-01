<?php

namespace Pronto\Intake;

use Pronto\OrderIntake;

final class KioskIntake extends OrderIntake
{
    public function channel(): string
    {
        return 'kiosk';
    }

    protected function createReader(): OrderReader
    {
        return new KioskReader();
    }
}
