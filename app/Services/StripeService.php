<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;
use Stripe\Webhook;

class StripeService
{
    public function __construct(
        private OrderService $orderService,
    ) {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * @throws ApiErrorException
     */
    public function createCheckoutSession(Order $order): Session
    {
        $order->load('items');

        $lineItems = $this->buildProductLineItems($order);

        if ((float) $order->shipping_amount > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'product_data' => [
                        'name' => 'Shipping',
                    ],
                    'unit_amount' => (int) round((float) $order->shipping_amount * 100),
                ],
                'quantity' => 1,
            ];
        }

        if ((float) $order->tax_amount > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'product_data' => [
                        'name' => 'Tax',
                    ],
                    'unit_amount' => (int) round((float) $order->tax_amount * 100),
                ],
                'quantity' => 1,
            ];
        }

        return Session::create([
            'mode' => 'payment',
            'customer_email' => $order->email,
            'line_items' => $lineItems,
            'metadata' => [
                'order_id' => (string) $order->id,
                'order_number' => $order->order_number,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'order_id' => (string) $order->id,
                    'order_number' => $order->order_number,
                ],
            ],
            'success_url' => route('checkout.confirmation', $order).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.confirmation', $order).'?cancelled=1',
        ]);
    }

    public function constructWebhookEvent(string $payload, ?string $signature): \Stripe\Event
    {
        return Webhook::constructEvent(
            $payload,
            $signature ?? '',
            config('services.stripe.webhook_secret')
        );
    }

    /**
     * Fallback when the webhook has not arrived yet (e.g. local dev).
     */
    public function syncOrderFromSession(Order $order, string $sessionId): bool
    {
        if ($order->status !== OrderStatus::Pending) {
            return false;
        }

        try {
            $session = Session::retrieve($sessionId, [
                'expand' => ['payment_intent'],
            ]);
        } catch (ApiErrorException) {
            return false;
        }

        if ((int) ($session->metadata['order_id'] ?? 0) !== $order->id) {
            return false;
        }

        if ($session->payment_status !== 'paid') {
            return false;
        }

        $paymentIntentId = is_string($session->payment_intent)
            ? $session->payment_intent
            : $session->payment_intent?->id;

        if (! $paymentIntentId) {
            return false;
        }

        return $this->orderService->markAsPaid($order, $paymentIntentId);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildProductLineItems(Order $order): array
    {
        $subtotal = (float) $order->subtotal;
        $discount = (float) $order->discount_amount;
        $targetCents = (int) round(max(0, $subtotal - $discount) * 100);
        $items = $order->items->values();
        $lineItems = [];
        $allocatedCents = 0;

        foreach ($items as $index => $item) {
            $name = $item->product_name;

            if ($item->variant_name) {
                $name .= ' ('.$item->variant_name.')';
            }

            if ($item->quantity > 1) {
                $name .= ' × '.$item->quantity;
            }

            if ($discount > 0 && $order->coupon_code) {
                $name .= ' (includes '.$order->coupon_code.' discount)';
            }

            $lineSubtotal = (float) $item->unit_price * $item->quantity;

            if ($index === $items->count() - 1) {
                $lineTotalCents = max(0, $targetCents - $allocatedCents);
            } else {
                $lineTotalCents = $subtotal > 0
                    ? (int) floor($lineSubtotal / $subtotal * $targetCents)
                    : 0;
                $allocatedCents += $lineTotalCents;
            }

            $lineItems[] = [
                'price_data' => [
                    'currency' => strtolower($order->currency),
                    'product_data' => [
                        'name' => $name,
                    ],
                    'unit_amount' => max(0, $lineTotalCents),
                ],
                'quantity' => 1,
            ];
        }

        return $lineItems;
    }
}
