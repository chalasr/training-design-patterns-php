<?php

namespace Pronto\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class OrderControllerTest extends WebTestCase
{
    public function testAWebOrderIsPlacedAdvancedAndInvoicedOverHttp(): void
    {
        $client = self::createClient();
        $client->disableReboot();
        $client->jsonRequest('POST', '/orders/web', [
            'customer' => ['name' => 'Alice', 'phone' => '+33612345678'],
            'items' => [['pizza' => 'reine']],
        ]);
        $this->assertResponseStatusCodeSame(201);
        $number = json_decode($client->getResponse()->getContent(), true)['number'];

        $client->request('POST', "/orders/$number/advance");
        $this->assertSame('au four', json_decode($client->getResponse()->getContent(), true)['status']);

        $client->request('GET', "/orders/$number/invoice");
        $this->assertStringStartsWith('Pronto France SAS', $client->getResponse()->getContent());
    }
}
