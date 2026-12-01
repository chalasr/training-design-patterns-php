<?php

namespace Pronto\Country;

final class FranceKit implements CountryKit
{
    public function createPhoneValidator(): PhoneValidator
    {
        return new RegexPhoneValidator('/^\+33[1-9]\d{8}$/');
    }

    public function createSmsGateway(): SmsGateway
    {
        return new SmsFranceGateway();
    }

    public function createInvoiceFormatter(): InvoiceFormatter
    {
        return new CompanyInvoice('Pronto France SAS - 12 rue de la Pâte, 75011 Paris', 10);
    }
}
