<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function success(Request $request)
    {
        return view('payment.success', [
            'message' => 'Payment Successful! Thank you for your purchase. Your order has been confirmed.',
        ]);
    }

    public function cancel(Request $request)
    {
        return view('payment.cancel', [
            'message' => 'Payment was cancelled. No charges were made. You can try again anytime.'
        ]);
    }
}
