<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PolicyController extends Controller
{
    public function shipping(): View
    {
        return view('storefront.policies.shipping');
    }

    public function returns(): View
    {
        return view('storefront.policies.returns');
    }

    public function privacy(): View
    {
        return view('storefront.policies.privacy');
    }
}
