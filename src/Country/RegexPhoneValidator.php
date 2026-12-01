<?php

namespace Pronto\Country;

final readonly class RegexPhoneValidator implements PhoneValidator
{
    public function __construct(
        private string $pattern,
    ) {
    }

    public function isValid(string $phone): bool
    {
        return 1 === preg_match($this->pattern, $phone);
    }
}
