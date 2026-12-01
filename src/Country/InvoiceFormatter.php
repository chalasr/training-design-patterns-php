<?php

namespace Pronto\Country;

interface InvoiceFormatter
{
    public function header(): string;

    /**
     * Un pourcentage entier : 10 pour 10 %.
     */
    public function vatRate(): int;
}
