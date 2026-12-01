<?php

namespace Pronto\Country;

final class BelgiumKit implements CountryKit
{
    public function createPhoneValidator(): PhoneValidator
    {
        return new RegexPhoneValidator('/^\+32\d{8,9}$/');
    }

    public function createSmsGateway(): SmsGateway
    {
        return new BelSmsGateway();
    }

    public function createInvoiceFormatter(): InvoiceFormatter
    {
        return new CompanyInvoice('Pronto Belgique SRL - 4 rue de la Mozzarella, 1000 Bruxelles', 6);
    }
}
