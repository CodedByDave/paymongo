<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReceiptMail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class POSController extends Controller
{
    public function index()
    {
        // Mock products (replace with DB later)
        $products = [
            ['id' => 1, 'name' => 'Mango Cheesecake', 'price' => 25, 'image' => '/images/mango.jpg'],
            ['id' => 2, 'name' => 'Chocolate Cake', 'price' => 15, 'image' => '/images/choco.jpg'],
            ['id' => 3, 'name' => 'Strawberry Cheesecake', 'price' => 20, 'image' => '/images/strawberry.jpg'],
            ['id' => 4, 'name' => 'Coca-cola', 'price' => 30, 'image' => '/images/coke.jpg'],
            ['id' => 5, 'name' => 'Sprite', 'price' => 30, 'image' => '/images/sprite.jpg'],
            ['id' => 6, 'name' => 'Mountain Dew', 'price' => 30, 'image' => '/images/dew.jpg'],
        ];

        return view('pos.index', compact('products'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'cart' => 'required|array|min:1',
        ]);

        try {
            $cart = collect($request->cart);

            // Calculate total and prepare cart data for email
            $total = $cart->sum(function ($item) {
                return $item['price'] * $item['quantity'];
            });

            $cartForEmail = $cart->map(function ($item) {
                return [
                    'name' => $item['name'],
                    'quantity' => (int) $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity']
                ];
            })->toArray();

            // Send receipt email FIRST
            Mail::to($request->email)->send(new ReceiptMail($cartForEmail, $total));

            Log::info('Receipt email sent before payment', [
                'email' => $request->email,
                'total' => $total
            ]);

            // Now create PayMongo checkout session
            $lineItems = $cart->map(function ($item) {
                return [
                    'name' => $item['name'],
                    'quantity' => (int) $item['quantity'],
                    'amount' => (int) ($item['price'] * 100), // cents
                    'currency' => 'PHP',
                ];
            })->values()->toArray();

            $payload = [
                'data' => [
                    'attributes' => [
                        'line_items' => $lineItems,
                        'payment_method_types' => ['card', 'gcash'],
                        'success_url' => route('payment.success'),
                        'cancel_url' => route('payment.cancel'),
                        'billing' => [
                            'email' => $request->email,
                        ]
                    ],
                ],
            ];

            $secretKey = env('PAYMONGO_SECRET_KEY');

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'Authorization' => 'Basic ' . base64_encode($secretKey . ':')
            ])->post('https://api.paymongo.com/v1/checkout_sessions', $payload);

            $responseData = $response->json();

            if ($response->failed()) {
                Log::error('PayMongo Checkout Failed', [
                    'status' => $response->status(),
                    'response' => $responseData,
                ]);

                $errorMessage = $responseData['errors'][0]['detail'] ?? 'Unknown payment gateway error';
                return response()->json(['error' => $errorMessage], 500);
            }

            Log::info('PayMongo Checkout Success', [
                'checkout_url' => $responseData['data']['attributes']['checkout_url']
            ]);

            return response()->json([
                'redirect_url' => $responseData['data']['attributes']['checkout_url']
            ]);

        } catch (\Exception $e) {
            Log::error('Checkout Exception: ' . $e->getMessage());
            return response()->json(['error' => 'Checkout failed: ' . $e->getMessage()], 500);
        }
    }
}
