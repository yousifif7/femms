<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Mail\OrderConfirmationMail;
use App\Mail\PaymentReceivedMail;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;

class OrderService
{
    public function __construct(
        private CartService $cartService,
        private CheckoutTotalsService $checkoutTotalsService,
        private CouponService $couponService,
        private InventoryService $inventoryService,
    ) {}

    public function createFromCart(Cart $cart, array $data): Order
    {
        $cart->load(['items.product', 'items.variant']);

        abort_if($cart->items->isEmpty(), 422, 'Your cart is empty.');

        $country = $data['shipping_address']['country'];
        $totals = $this->checkoutTotalsService->calculate($cart, $country);
        $coupon = $totals['coupon'];

        return DB::transaction(function () use ($cart, $data, $totals, $coupon) {
            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => Auth::id(),
                'email' => $data['email'],
                'status' => OrderStatus::Pending,
                'subtotal' => $totals['subtotal'],
                'discount_amount' => $totals['discount'],
                'shipping_amount' => $totals['shipping']['amount'],
                'tax_amount' => $totals['tax_amount'],
                'total' => $totals['total'],
                'currency' => config('checkout.currency', 'USD'),
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'shipping_address' => $data['shipping_address'],
                'billing_address' => $data['billing_address'],
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'product_sku' => $item->product->sku,
                    'variant_name' => $item->variant?->name,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total' => $item->lineTotal(),
                ]);
            }

            $order->load('items.product', 'items.variant');
            $this->inventoryService->validateOrderStock($order);

            return $order;
        });
    }

    public function handoffToPayment(Order $order, Cart $cart): void
    {
        $this->cartService->clear($cart);
        $this->couponService->clear();
    }

    public function abandonPendingOrder(Order $order): void
    {
        if ($order->status !== OrderStatus::Pending) {
            return;
        }

        $order->delete();
    }

    public function markAsPaid(Order $order, string $paymentIntentId): bool
    {
        if ($order->status !== OrderStatus::Pending) {
            return false;
        }

        $wasPaid = DB::transaction(function () use ($order, $paymentIntentId) {
            $order->refresh();

            if ($order->status !== OrderStatus::Pending) {
                return false;
            }

            $this->inventoryService->deductForOrder($order);

            $order->update([
                'status' => OrderStatus::Paid,
                'stripe_payment_id' => $paymentIntentId,
                'paid_at' => now(),
            ]);

            if ($order->coupon_id) {
                $order->loadMissing('coupon');
                if ($order->coupon) {
                    $this->couponService->incrementUsage($order->coupon);
                }
            }

            return true;
        });

        if ($wasPaid) {
            $order->refresh();
            Mail::to($order->email)->queue(new OrderConfirmationMail($order));
            Mail::to($order->email)->queue(new PaymentReceivedMail($order));
        }

        return $wasPaid;
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'FMS-'.now()->format('ymd').'-'.strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
