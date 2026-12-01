<?php

namespace Pronto\Country;

interface PhoneValidator
{
    public function isValid(string $phone): bool;
}
