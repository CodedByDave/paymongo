@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-green-50 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h1>
            <p class="text-gray-600 mb-6">{{ $message ?? 'Thank you for your purchase!' }}</p>

            @if(isset($email))
            <p class="text-sm text-gray-500 mb-6">
                Receipt sent to: <strong>{{ $email }}</strong>
            </p>
            @endif

            <a href="{{ route('pos.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
