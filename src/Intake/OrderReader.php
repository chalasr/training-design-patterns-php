<?php

namespace Pronto\Intake;

interface OrderReader
{
    public function read(mixed $payload): ReceivedOrder;
}
