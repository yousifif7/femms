<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Exception\UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function __construct(
        private OrderService $orderService,
        private StripeService $stripeService,
    ) {}

    public function __invoke(Request $request): Response
    {
        try {
            $event = $this->stripeService->constructWebhookEvent(
                $request->getContent(),
                $request->header('Stripe-Signature')
            );
        } catch (UnexpectedValueException|SignatureVerificationException) {
            return response('Invalid payload', 400);
        }

        match ($event->type) {
            'payment_intent.succeeded' => $this->handlePaymentIntentSucceeded($event->data->object),
            'checkout.session.completed' => $this->handleCheckoutSessionCompleted($event->data->object),
            default => null,
        };

        return response('OK', 200);
    }

    private function handlePaymentIntentSucceeded(object $paymentIntent): void
    {
        $orderId = (int) ($paymentIntent->metadata['order_id'] ?? 0);

        if (! $orderId) {
            return;
        }

        $order = Order::find($orderId);

        if (! $order) {
            return;
        }

        $this->orderService->markAsPaid($order, $paymentIntent->id);
    }

    private function handleCheckoutSessionCompleted(object $session): void
    {
        if ($session->payment_status !== 'paid') {
            return;
        }

        $orderId = (int) ($session->metadata['order_id'] ?? 0);

        if (! $orderId) {
            return;
        }

        $order = Order::find($orderId);

        if (! $order) {
            return;
        }

        $paymentIntentId = is_string($session->payment_intent)
            ? $session->payment_intent
            : $session->payment_intent?->id;

        if (! $paymentIntentId) {
            return;
        }

        $this->orderService->markAsPaid($order, $paymentIntentId);
    }
}
