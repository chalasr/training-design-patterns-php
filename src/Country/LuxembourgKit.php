<?php

namespace Pronto\Country;

final class LuxembourgKit implements CountryKit
{
    public function createPhoneValidator(): PhoneValidator
    {
        return new RegexPhoneValidator('/^\+352\d{6,9}$/');
    }

    public function createSmsGateway(): SmsGateway
    {
        return new LuxSmsGateway();
    }

    public function createInvoiceFormatter(): InvoiceFormatter
    {
        return new CompanyInvoice('Pronto Luxembourg SARL - 2 place de la Burrata, 1111 Luxembourg', 3);
    }
}
