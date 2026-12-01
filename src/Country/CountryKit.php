<?php

namespace Pronto\Country;

interface CountryKit
{
    public function createPhoneValidator(): PhoneValidator;

    public function createSmsGateway(): SmsGateway;

    public function createInvoiceFormatter(): InvoiceFormatter;
}
