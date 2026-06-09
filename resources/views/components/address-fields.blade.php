@props(['prefix' => 'shipping', 'countries' => [], 'values' => []])

@php
    $fields = [
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'company' => 'Company (optional)',
        'line1' => 'Address line 1',
        'line2' => 'Address line 2 (optional)',
        'city' => 'City',
        'state' => 'State / Province',
        'postal_code' => 'Postal code',
        'phone' => 'Phone (optional)',
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @foreach (['first_name', 'last_name'] as $field)
        <div>
            <label for="{{ $prefix }}_{{ $field }}" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields[$field] }}</label>
            <input
                type="text"
                id="{{ $prefix }}_{{ $field }}"
                name="{{ $prefix }}_{{ $field }}"
                value="{{ old($prefix.'_'.$field, $values[$field] ?? '') }}"
                required
                class="input-field"
            >
            @error($prefix.'_'.$field)
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_company" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['company'] }}</label>
        <input type="text" id="{{ $prefix }}_company" name="{{ $prefix }}_company" value="{{ old($prefix.'_company', $values['company'] ?? '') }}" class="input-field">
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_line1" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['line1'] }}</label>
        <input type="text" id="{{ $prefix }}_line1" name="{{ $prefix }}_line1" value="{{ old($prefix.'_line1', $values['line1'] ?? '') }}" required class="input-field">
        @error($prefix.'_line1')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_line2" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['line2'] }}</label>
        <input type="text" id="{{ $prefix }}_line2" name="{{ $prefix }}_line2" value="{{ old($prefix.'_line2', $values['line2'] ?? '') }}" class="input-field">
    </div>

    <div>
        <label for="{{ $prefix }}_city" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['city'] }}</label>
        <input type="text" id="{{ $prefix }}_city" name="{{ $prefix }}_city" value="{{ old($prefix.'_city', $values['city'] ?? '') }}" required class="input-field">
        @error($prefix.'_city')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $prefix }}_state" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['state'] }}</label>
        <input type="text" id="{{ $prefix }}_state" name="{{ $prefix }}_state" value="{{ old($prefix.'_state', $values['state'] ?? '') }}" class="input-field">
    </div>

    <div>
        <label for="{{ $prefix }}_postal_code" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['postal_code'] }}</label>
        <input type="text" id="{{ $prefix }}_postal_code" name="{{ $prefix }}_postal_code" value="{{ old($prefix.'_postal_code', $values['postal_code'] ?? '') }}" required class="input-field">
        @error($prefix.'_postal_code')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="{{ $prefix }}_country" class="block text-sm font-medium text-luxury-black/80 mb-1">Country</label>
        <select
            id="{{ $prefix }}_country"
            name="{{ $prefix }}_country"
            required
            @if ($prefix === 'shipping')
                x-on:change="updateShipping($event.target.value)"
            @endif
            {{ $attributes->merge(['class' => 'input-field']) }}
        >
            @foreach ($countries as $code => $name)
                <option value="{{ $code }}" @selected(old($prefix.'_country', $values['country'] ?? '') === $code)>{{ $name }}</option>
            @endforeach
        </select>
        @error($prefix.'_country')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="sm:col-span-2">
        <label for="{{ $prefix }}_phone" class="block text-sm font-medium text-luxury-black/80 mb-1">{{ $fields['phone'] }}</label>
        <input type="text" id="{{ $prefix }}_phone" name="{{ $prefix }}_phone" value="{{ old($prefix.'_phone', $values['phone'] ?? '') }}" class="input-field">
    </div>
</div>
