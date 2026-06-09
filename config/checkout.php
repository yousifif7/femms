<?php

return [

    'currency' => 'USD',

    /*
    | Tax rate as a decimal (e.g. 0.08 = 8%). Set CHECKOUT_TAX_RATE in .env.
    */
    'tax_rate' => (float) env('CHECKOUT_TAX_RATE', 0),

    'countries' => [
        'US' => 'United States',
        'CA' => 'Canada',
        'GB' => 'United Kingdom',
        'AU' => 'Australia',
        'DE' => 'Germany',
        'FR' => 'France',
        'IT' => 'Italy',
        'ES' => 'Spain',
        'NL' => 'Netherlands',
        'JP' => 'Japan',
        'MX' => 'Mexico',
    ],

];
