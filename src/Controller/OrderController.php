<?php

namespace Pronto\Controller;

use Pronto\Invoice;
use Pronto\OrderReception;
use Pronto\OrderRepository;
use Pronto\OrderService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController
{
    #[Route('/orders/{channel}', methods: ['POST'])]
    public function receive(string $channel, Request $request, OrderReception $reception): JsonResponse
    {
        $payload = 'phone' === $channel ? $request->getContent() : $request->toArray();
        $order = $reception->receive($channel, $payload, new \DateTimeImmutable());

        return new JsonResponse(['number' => $order->number], Response::HTTP_CREATED);
    }

    #[Route('/orders/{number}/advance', methods: ['POST'], requirements: ['number' => '\d+'])]
    public function advance(int $number, OrderService $service): JsonResponse
    {
        $order = $service->advance($number);

        return new JsonResponse(['number' => $order->number, 'status' => $order->status->value]);
    }

    #[Route('/orders/{number}/invoice', methods: ['GET'], requirements: ['number' => '\d+'])]
    public function invoice(int $number, OrderRepository $orders): Response
    {
        return new Response(Invoice::render($orders->get($number)), headers: ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
