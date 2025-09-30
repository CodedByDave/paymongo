@extends('layouts.app')

@section('content')
    <div class="flex h-screen bg-gray-50">
        <!-- Products -->
        <div class="w-2/3 p-6 overflow-y-auto">
            <h1 class="text-2xl font-bold mb-4">Menu</h1>
            <div class="grid grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-2xl shadow hover:shadow-lg transition p-4 flex flex-col items-center">
                        <img src="{{ $product['image'] }}" class="w-full h-32 object-cover rounded-lg mb-3">
                        <h3 class="text-lg font-semibold text-gray-700">{{ $product['name'] }}</h3>
                        <p class="text-gray-500 text-sm mb-2">₱{{ $product['price'] }}</p>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-2 mt-auto add-to-cart"
                            data-id="{{ $product['id'] }}" data-name="{{ $product['name'] }}"
                            data-price="{{ $product['price'] }}">
                            Add to Cart
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Cart -->
        <div class="w-1/3 bg-white border-l p-6 flex flex-col">
            <h2 class="text-xl font-bold mb-4">Your Cart</h2>
            <ul id="cart-items" class="space-y-2 flex-1 overflow-y-auto"></ul>
            <div class="mt-4 border-t pt-4">
                <p class="text-lg font-semibold">Total: ₱<span id="cart-total">0</span></p>
                <button id="checkout-btn"
                    class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg mt-4 font-semibold">
                    Checkout
                </button>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div id="checkout-modal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl shadow-xl w-96 p-6">
            <h2 class="text-lg font-bold mb-4">Checkout</h2>
            <form id="checkout-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-600">Email</label>
                    <input type="email" name="email" placeholder="your@email.com"
                        class="mt-1 border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        required>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-4 py-3 font-semibold">
                    Proceed to Pay
                </button>
                <button type="button" id="cancel-checkout"
                    class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg px-4 py-3 font-semibold">
                    Cancel
                </button>
            </form>
        </div>
    </div>

    <script>
        let cart = [];

        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', () => {
                let id = btn.dataset.id;
                let name = btn.dataset.name;
                let price = parseFloat(btn.dataset.price);

                let existing = cart.find(item => item.id == id);
                if (existing) {
                    existing.quantity++;
                } else {
                    cart.push({ id, name, price, quantity: 1 });
                }
                renderCart();
            });
        });

        function renderCart() {
            let list = document.getElementById('cart-items');
            let total = 0;
            list.innerHTML = '';
            cart.forEach((item, index) => {
                total += item.price * item.quantity;
                list.innerHTML += `
                    <li class="flex justify-between items-center bg-gray-100 rounded-lg px-3 py-2">
                        <div>
                            <p class="font-medium text-gray-700">${item.name}</p>
                            <p class="text-sm text-gray-500">x${item.quantity} = ₱${item.price * item.quantity}</p>
                        </div>
                        <button onclick="removeItem(${index})" class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                    </li>`;
            });
            document.getElementById('cart-total').textContent = total;
        }

        function removeItem(i) {
            cart.splice(i, 1);
            renderCart();
        }

        document.getElementById('checkout-btn').addEventListener('click', () => {
            document.getElementById('checkout-modal').classList.remove('hidden');
        });

        document.getElementById('cancel-checkout').addEventListener('click', () => {
            document.getElementById('checkout-modal').classList.add('hidden');
        });

        document.getElementById('checkout-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            let email = e.target.email.value;
            let submitBtn = e.target.querySelector('button[type="submit"]');

            // Show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            try {
                let res = await fetch("{{ route('pos.checkout') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ email, cart })
                });

                let data = await res.json();

                if (res.ok && data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    let errorMessage = data.error || 'Error creating checkout session';
                    alert(errorMessage);
                    console.error('Checkout error:', data);
                }
            } catch (error) {
                console.error('Network error:', error);
                alert('Network error. Please check your connection and try again.');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitBtn.textContent = 'Proceed to Pay';
            }
        });

    </script>
@endsection
