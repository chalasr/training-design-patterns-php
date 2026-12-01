<?php

namespace Pronto\Country;

final readonly class CompanyInvoice implements InvoiceFormatter
{
    public function __construct(
        private string $header,
        private int $vatRate,
    ) {
    }

    public function header(): string
    {
        return $this->header;
    }

    public function vatRate(): int
    {
        return $this->vatRate;
    }
}
