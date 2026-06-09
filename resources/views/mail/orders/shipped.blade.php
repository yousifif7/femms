<x-mail::message>
# Your order is on its way

Good news — order **{{ $order->order_number }}** has shipped.

@if ($order->tracking_number)
**Tracking number:** {{ $order->tracking_number }}
@endif

@if ($order->shipped_at)
**Shipped on:** {{ $order->shipped_at->format('F j, Y') }}
@endif

## Ship to

@php($addr = $order->shipping_address)
{{ $addr['first_name'] }} {{ $addr['last_name'] }}  
{{ $addr['line1'] }}  
@if (! empty($addr['line2'])){{ $addr['line2'] }}  
@endif
{{ $addr['city'] }}{{ ! empty($addr['state']) ? ', '.$addr['state'] : '' }} {{ $addr['postal_code'] }}  
{{ config('checkout.countries.'.$addr['country'], $addr['country']) }}

## Items in this shipment

@foreach ($order->items as $item)
- **{{ $item->product_name }}**@if ($item->variant_name) ({{ $item->variant_name }})@endif × {{ $item->quantity }}
@endforeach

Thanks for shopping with us,<br>
{{ config('app.name') }}
</x-mail::message>
