<x-mail::message>
# Payment received

We have received your payment of **{{ $order->formattedTotal() }}** for order **{{ $order->order_number }}**.

@if ($order->stripe_payment_id)
Reference: `{{ $order->stripe_payment_id }}`
@endif

You will receive a separate email when your order ships.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
