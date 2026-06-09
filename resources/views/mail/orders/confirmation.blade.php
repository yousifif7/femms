<x-mail::message>
# Order confirmed

Thank you for your order, **{{ $order->order_number }}**!

Your payment has been received and we are preparing your items for shipment.

## Order summary

@foreach ($order->items as $item)
- **{{ $item->product_name }}**@if ($item->variant_name) ({{ $item->variant_name }})@endif × {{ $item->quantity }} — ${{ number_format((float) $item->total, 2) }}
@endforeach

**Subtotal:** ${{ number_format((float) $order->subtotal, 2) }}  
**Shipping:** ${{ number_format((float) $order->shipping_amount, 2) }}  
**Tax:** ${{ number_format((float) $order->tax_amount, 2) }}  
**Total:** {{ $order->formattedTotal() }}

## Ship to

@php($addr = $order->shipping_address)
{{ $addr['first_name'] }} {{ $addr['last_name'] }}  
{{ $addr['line1'] }}  
@if ($addr['line2']){{ $addr['line2'] }}  
@endif
{{ $addr['city'] }}{{ $addr['state'] ? ', '.$addr['state'] : '' }} {{ $addr['postal_code'] }}  
{{ config('checkout.countries.'.$addr['country'], $addr['country']) }}

We will email you when your order ships.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
