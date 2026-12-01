<?php

namespace Pronto\Intake;

use Pronto\OrderIntake;

final class WebIntake extends OrderIntake
{
    public function channel(): string
    {
        return 'web';
    }

    protected function createReader(): OrderReader
    {
        return new WebReader();
    }
}
