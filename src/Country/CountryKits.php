<?php

namespace Pronto\Country;

final class CountryKits
{
    public static function for(string $country): CountryKit
    {
        return match ($country) {
            'FR' => new FranceKit(),
            'BE' => new BelgiumKit(),
            'LU' => new LuxembourgKit(),
            default => throw new UnservedCountry("Pays non desservi : $country"),
        };
    }
}
