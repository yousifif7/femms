<div class="bg-white border border-luxury-gold/20 rounded-sm p-6 space-y-3 text-sm shadow-luxury">
    <div class="flex justify-between">
        <span class="text-luxury-black/60">Subtotal</span>
        <span class="font-medium">${{ number_format($subtotal, 2) }}</span>
    </div>
    @if(($discount ?? 0) > 0)
        <div class="flex justify-between">
            <span class="text-luxury-black/60">Discount</span>
            <span class="font-medium text-green-700">-${{ number_format($discount, 2) }}</span>
        </div>
    @endif
    <div class="flex justify-between">
        <span class="text-luxury-black/60">Shipping</span>
        <span class="font-medium" @if(isset($shippingId)) id="{{ $shippingId }}" @endif>
            @if(isset($shipping))
                @if($shipping['amount'] > 0)
                    ${{ number_format($shipping['amount'], 2) }}
                @else
                    Free
                @endif
            @else
                —
            @endif
        </span>
    </div>
    @if(isset($shipping) && $shipping['estimated_days'])
        <p class="text-xs text-luxury-black/50" @if(isset($shippingDaysId)) id="{{ $shippingDaysId }}" @endif>
            {{ $shipping['rate_name'] }} · {{ $shipping['estimated_days'] }}
        </p>
    @endif
    <div class="flex justify-between">
        <span class="text-luxury-black/60">
            Tax
            @if(($taxRatePercent ?? 0) > 0)
                ({{ number_format($taxRatePercent, 1) }}%)
            @endif
        </span>
        <span class="font-medium" @if(isset($taxId)) id="{{ $taxId }}" @endif>
            ${{ number_format($taxAmount ?? 0, 2) }}
        </span>
    </div>
    <div class="border-t border-luxury-gold/20 pt-3 flex justify-between text-base">
        <span class="font-semibold">Total</span>
        <span class="font-semibold" @if(isset($totalId)) id="{{ $totalId }}" @endif>
            ${{ number_format($total ?? $subtotal, 2) }}
        </span>
    </div>
</div>
