<?php

namespace Pronto\Intake;

use Pronto\OrderIntake;

final class PhoneIntake extends OrderIntake
{
    public function channel(): string
    {
        return 'phone';
    }

    protected function createReader(): OrderReader
    {
        return new PhoneReader();
    }
}
