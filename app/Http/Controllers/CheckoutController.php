<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CheckoutTotalsService;
use App\Services\CouponService;
use App\Services\OrderService;
use App\Services\ShippingService;
use App\Services\StripeService;
use App\Services\TaxService;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;
use Stripe\Exception\ApiErrorException;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private CheckoutTotalsService $checkoutTotalsService,
        private CouponService $couponService,
        private OrderService $orderService,
        private StripeService $stripeService,
    ) {}

    public function index(Request $request)
    {
        $cart = $this->cartService->getCartWithItems();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('success', 'Your cart is empty.');
        }

        $country = $request->string('country', 'US')->toString();
        $countries = config('checkout.countries', []);

        if (! array_key_exists($country, $countries)) {
            $country = 'US';
        }

        $totals = $this->checkoutTotalsService->calculate($cart, $country);
        $coupon = $totals['coupon'];

        return view('storefront.checkout.index', [
            'cart' => $cart,
            'subtotal' => $totals['subtotal'],
            'discount' => $totals['discount'],
            'shipping' => $totals['shipping'],
            'taxAmount' => $totals['tax_amount'],
            'taxRatePercent' => $totals['tax_rate_percent'],
            'total' => $totals['total'],
            'countries' => $countries,
            'selectedCountry' => $country,
            'defaultEmail' => Auth::user()?->email,
            'paymentCancelled' => $request->boolean('cancelled'),
            'appliedCoupon' => $coupon,
        ]);
    }

    public function shippingQuote(Request $request)
    {
        $countries = config('checkout.countries', []);

        $request->validate([
            'country' => ['required', 'string', 'size:2', 'in:'.implode(',', array_keys($countries))],
        ]);

        $cart = $this->cartService->getCartWithItems();
        $country = $request->string('country')->toString();
        $totals = $this->checkoutTotalsService->calculate($cart, $country);

        return response()->json([
            'shipping_amount' => $totals['shipping']['amount'],
            'shipping_label' => $totals['shipping']['rate_name'],
            'shipping_zone' => $totals['shipping']['zone_name'],
            'estimated_days' => $totals['shipping']['estimated_days'],
            'discount_amount' => $totals['discount'],
            'tax_amount' => $totals['tax_amount'],
            'total' => $totals['total'],
            'formatted' => [
                'shipping' => $totals['shipping']['amount'] > 0 ? '$'.number_format($totals['shipping']['amount'], 2) : 'Free',
                'discount' => $totals['discount'] > 0 ? '-$'.number_format($totals['discount'], 2) : null,
                'tax' => '$'.number_format($totals['tax_amount'], 2),
                'total' => '$'.number_format($totals['total'], 2),
            ],
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        $cart = $this->cartService->getCartWithItems();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        if (blank(config('services.stripe.secret'))) {
            return back()->withErrors(['payment' => 'Payment is not configured. Please contact support.']);
        }

        try {
            $order = $this->orderService->createFromCart($cart, [
                'email' => $request->input('email'),
                'shipping_address' => $request->shippingAddress(),
                'billing_address' => $request->billingAddress(),
                'notes' => $request->input('notes'),
            ]);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['stock' => $e->getMessage()]);
        }

        try {
            $session = $this->stripeService->createCheckoutSession($order);
        } catch (ApiErrorException $e) {
            $this->orderService->abandonPendingOrder($order);

            return back()->withInput()->withErrors(['payment' => 'Unable to start payment. Please try again.']);
        }

        $this->orderService->handoffToPayment($order, $cart);
        session(['recent_order_id' => $order->id]);

        return redirect()->away($session->url);
    }

    public function confirmation(Request $request, Order $order)
    {
        $canView = session('recent_order_id') === $order->id
            || (Auth::check() && Auth::id() === $order->user_id);

        abort_unless($canView, 404);

        if ($request->filled('session_id')) {
            $this->stripeService->syncOrderFromSession($order, $request->string('session_id')->toString());
            $order->refresh();
        }

        $order->load('items');

        return view('storefront.checkout.confirmation', compact('order'));
    }
}
