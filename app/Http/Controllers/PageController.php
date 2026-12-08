<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function productPolicy()
    {
        return view('pages.terms.product-policy');
    }

    public function shippingPolicy()
    {
        return view('pages.terms.shipping-policy');
    }

    public function refundPolicy()
    {
        return view('pages.terms.refund-policy');
    }

    public function userRights()
    {
        return view('pages.terms.user-rights');
    }
}
