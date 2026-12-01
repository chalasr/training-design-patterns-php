<?php

namespace Pronto\Controller;

use Pronto\Invoice;
use Pronto\OrderIntake;
use Pronto\OrderRepository;
use Pronto\OrderService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController
{
    #[Route('/orders/{channel}', methods: ['POST'])]
    public function receive(string $channel, Request $request): JsonResponse
    {
        $payload = 'phone' === $channel ? $request->getContent() : $request->toArray();
        $order = (new OrderIntake())->receive($channel, $payload, new \DateTimeImmutable());

        return new JsonResponse(['number' => $order->number], Response::HTTP_CREATED);
    }

    #[Route('/orders/{number}/advance', methods: ['POST'], requirements: ['number' => '\d+'])]
    public function advance(int $number): JsonResponse
    {
        $order = (new OrderService())->advance($number);

        return new JsonResponse(['number' => $order->number, 'status' => $order->status->value]);
    }

    #[Route('/orders/{number}/invoice', methods: ['GET'], requirements: ['number' => '\d+'])]
    public function invoice(int $number): Response
    {
        return new Response(Invoice::render((new OrderRepository())->get($number)), headers: ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
