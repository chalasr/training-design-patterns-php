<?php

namespace Pronto\Intake;

use Pronto\OrderIntake;

final class PartnerIntake extends OrderIntake
{
    public function channel(): string
    {
        return 'partner';
    }

    protected function createReader(): OrderReader
    {
        return new PartnerReader();
    }
}
