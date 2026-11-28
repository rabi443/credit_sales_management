@extends('layouts.customer')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Shopping Cart</h1>
            <p class="text-sm text-gray-500 mt-1">
                Review your selected products.
            </p>
        </div>

        <a href="{{ route('customer.products.index') }}"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl font-semibold text-center">
            Continue Shopping
        </a>
    </div>

    {{-- AJAX MESSAGE --}}
    <div id="cart-message" class="hidden p-3 rounded-lg text-sm"></div>

    @php
        $totalQuantity = 0;

        foreach ($products as $product) {
            $totalQuantity += (int) ($cart[$product->id]['quantity'] ?? 0);
        }
    @endphp

    @if($products->isEmpty())

        <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center">
            <div class="text-7xl mb-4">🛒</div>

            <h2 class="text-xl font-bold text-gray-800">
                Your cart is empty
            </h2>

            <p class="text-gray-500 mt-2">
                You haven't added any products yet.
            </p>

            <a href="{{ route('customer.products.index') }}"
               class="inline-block mt-5 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold">
                Explore Products
            </a>
        </div>

    @else

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- CART PRODUCTS --}}
            <div class="lg:col-span-2 space-y-4" id="cart-products">

                @foreach($products as $product)

                    @php
                        $quantity = (int) ($cart[$product->id]['quantity'] ?? 0);
                        $lineTotal = $product->selling_price * $quantity;
                    @endphp

                    <div class="bg-white border border-gray-200 rounded-2xl p-4 cart-product"
                         id="cart-product-{{ $product->id }}"
                         data-product-id="{{ $product->id }}"
                         data-price="{{ $product->selling_price }}">

                        <div class="flex flex-col sm:flex-row gap-4">

                            {{-- IMAGE --}}
                            <div class="w-full sm:w-32 h-32 bg-gray-100 rounded-xl overflow-hidden flex-shrink-0">

                                @if($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover"
                                         onerror="this.style.display='none';">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-5xl">
                                        📦
                                    </div>
                                @endif

                            </div>

                            {{-- DETAILS --}}
                            <div class="flex-1 space-y-3">

                                <div class="flex justify-between gap-3">
                                    <div>
                                        <h3 class="font-bold text-gray-800">
                                            {{ $product->name }}
                                        </h3>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">Unit Price</p>
                                        <p class="font-semibold text-indigo-700">
                                            Rs. {{ number_format($product->selling_price, 2) }}
                                        </p>
                                    </div>
                                </div>

                                {{-- QUANTITY --}}
                                <div class="flex flex-wrap justify-between items-end gap-3">

                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">
                                            Quantity
                                        </label>

                                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">

                                            <button type="button"
                                                    class="quantity-minus px-3 py-2 bg-gray-100 hover:bg-gray-200"
                                                    aria-label="Decrease quantity">
                                                −
                                            </button>

                                            <input type="number"
                                                   class="cart-quantity w-16 text-center border-0 focus:ring-0"
                                                   value="{{ $quantity }}"
                                                   min="1"
                                                   max="{{ (int) $product->stock }}"
                                                   data-product-id="{{ $product->id }}">

                                            <button type="button"
                                                    class="quantity-plus px-3 py-2 bg-gray-100 hover:bg-gray-200"
                                                    aria-label="Increase quantity">
                                                +
                                            </button>

                                        </div>

                                        <p class="text-xs text-gray-400 mt-1">
                                            Available: {{ (int) $product->stock }}
                                        </p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-xs text-gray-500">Subtotal</p>
                                        <p class="font-bold text-gray-800 cart-line-total">
                                            Rs. {{ number_format($lineTotal, 2) }}
                                        </p>
                                    </div>

                                </div>

                                {{-- REMOVE --}}
                                <button type="button"
                                        class="remove-cart-product text-red-600 hover:text-red-800 text-sm font-semibold"
                                        data-product-id="{{ $product->id }}">
                                    Remove
                                </button>

                            </div>
                        </div>

                    </div>

                @endforeach

            </div>

            {{-- ORDER SUMMARY --}}
            <div class="lg:col-span-1">

                <div class="bg-white border border-gray-200 rounded-2xl p-5 sticky top-5 space-y-5">

                    <h2 class="text-lg font-bold text-gray-800">
                        Cart Summary
                    </h2>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Items</span>
                        <span class="font-semibold" id="cart-total-quantity">
                            {{ $totalQuantity }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Subtotal</span>
                        <span class="font-semibold" id="cart-subtotal">
                            Rs. {{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    <div class="border-t border-gray-200 pt-4 flex justify-between">
                        <span class="font-bold text-gray-800">Total</span>
                        <span class="text-xl font-bold text-indigo-700" id="cart-total">
                            Rs. {{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    <button type="button"
                            disabled
                            class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl font-bold cursor-not-allowed">
                        Checkout (Coming Soon)
                    </button>

                    <p class="text-xs text-center text-gray-400">
                        Checkout is currently unavailable.
                    </p>

                    <a href="{{ route('customer.products.index') }}"
                       class="block text-center text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
                        Continue Shopping
                    </a>

                </div>

            </div>

        </div>

    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const messageBox = document.getElementById('cart-message');

    function showMessage(message, success = true) {
        messageBox.textContent = message;
        messageBox.className = 'p-3 rounded-lg text-sm ' +
            (success
                ? 'bg-green-100 text-green-700'
                : 'bg-red-100 text-red-700');

        messageBox.classList.remove('hidden');

        setTimeout(() => {
            messageBox.classList.add('hidden');
        }, 3500);
    }

    function formatMoney(amount) {
        return 'Rs. ' + Number(amount).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updateSummary() {
        let totalQuantity = 0;
        let subtotal = 0;

        document.querySelectorAll('.cart-product').forEach(product => {
            const price = parseFloat(product.dataset.price);
            const quantityInput = product.querySelector('.cart-quantity');
            const quantity = parseInt(quantityInput.value) || 0;

            totalQuantity += quantity;
            subtotal += price * quantity;
        });

        document.getElementById('cart-total-quantity').textContent = totalQuantity;
        document.getElementById('cart-subtotal').textContent = formatMoney(subtotal);
        document.getElementById('cart-total').textContent = formatMoney(subtotal);
    }

    async function sendCartRequest(url, method, data) {
        const response = await fetch(url, {
            method: method,
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || result.success === false) {
            throw new Error(result.message || 'Unable to update cart.');
        }

        return result;
    }

    // UPDATE QUANTITY AUTOMATICALLY
    async function updateQuantity(productId, quantity, input) {

        const card = document.getElementById('cart-product-' + productId);

        if (!card) return;

        const maxStock = parseInt(input.max);

        if (!Number.isInteger(quantity) || quantity < 1) {
            showMessage('Quantity must be at least 1.', false);
            return;
        }

        if (quantity > maxStock) {
            showMessage('Only ' + maxStock + ' items are available.', false);
            return;
        }

        input.disabled = true;

        try {
            await sendCartRequest(
                @json(route('customer.cart.update', ':product')),
                'PUT',
                { quantity: quantity }
            ).then(() => {
                // The URL placeholder is replaced below.
            });

        } catch (error) {
            showMessage(error.message, false);
        } finally {
            input.disabled = false;
        }
    }

    // AJAX QUANTITY UPDATE
    async function saveQuantity(productId, quantity, input) {

        const url = @json(route('customer.cart.update', ['product' => '__PRODUCT__'])).replace('__PRODUCT__', productId);

        input.disabled = true;

        try {
            const result = await sendCartRequest(url, 'PUT', {
                quantity: quantity
            });

            const card = document.getElementById('cart-product-' + productId);
            const price = parseFloat(card.dataset.price);

            card.querySelector('.cart-line-total').textContent =
                formatMoney(price * quantity);

            updateSummary();

            showMessage(result.message || 'Cart updated successfully.');

        } catch (error) {
            showMessage(error.message, false);
        } finally {
            input.disabled = false;
        }
    }

    // INPUT CHANGE
    document.querySelectorAll('.cart-quantity').forEach(input => {

        let previousValue = input.value;

        input.addEventListener('change', function () {

            const quantity = parseInt(this.value);
            const productId = this.dataset.productId;

            if (!Number.isInteger(quantity) || quantity < 1 || quantity > parseInt(this.max)) {
                this.value = previousValue;
                showMessage('Please enter a valid quantity.', false);
                return;
            }

            if (quantity === parseInt(previousValue)) return;

            saveQuantity(productId, quantity, this);
            previousValue = quantity;
        });

    });

    // PLUS / MINUS BUTTONS
    document.querySelectorAll('.cart-product').forEach(card => {

        const input = card.querySelector('.cart-quantity');

        card.querySelector('.quantity-minus').addEventListener('click', function () {

            let quantity = parseInt(input.value);

            if (quantity > 1 && !input.disabled) {
                quantity--;
                input.value = quantity;
                input.dispatchEvent(new Event('change'));
            }

        });

        card.querySelector('.quantity-plus').addEventListener('click', function () {

            let quantity = parseInt(input.value);
            const max = parseInt(input.max);

            if (quantity < max && !input.disabled) {
                quantity++;
                input.value = quantity;
                input.dispatchEvent(new Event('change'));
            } else {
                showMessage('Maximum available stock reached.', false);
            }

        });

    });

    // REMOVE PRODUCT
    document.querySelectorAll('.remove-cart-product').forEach(button => {

        button.addEventListener('click', async function () {

            if (!confirm('Remove this product from cart?')) return;

            const productId = this.dataset.productId;
            const url = @json(route('customer.cart.remove', ['product' => '__PRODUCT__'])).replace('__PRODUCT__', productId);

            this.disabled = true;

            try {
                const result = await sendCartRequest(url, 'DELETE', {});

                document.getElementById('cart-product-' + productId)?.remove();

                updateSummary();

                showMessage(result.message || 'Product removed from cart.');

                if (document.querySelectorAll('.cart-product').length === 0) {
                    window.location.reload();
                }

            } catch (error) {
                showMessage(error.message, false);
                this.disabled = false;
            }

        });

    });

});
</script>

@endsection
