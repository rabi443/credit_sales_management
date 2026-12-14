@extends('layouts.credit')

@section('content')

@php
    $allItemsLinked = $temporarySale->items->isNotEmpty()
        && $temporarySale->items->every(fn ($item) => !empty($item->product_id));
@endphp

<div class="max-w-7xl mx-auto px-4 py-6 space-y-6">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Temporary Bill #{{ $temporarySale->id }}
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Customer: {{ $temporarySale->customer->name ?? 'N/A' }}
                @if(!empty($temporarySale->customer->phone))
                    | {{ $temporarySale->customer->phone }}
                @endif
            </p>
        </div>

        <a href="{{ route('credits.temporary-sales.index') }}"
           class="px-4 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 text-center">
            Back to Temporary Bills
        </a>
    </div>

    {{-- SUCCESS AND ERROR MESSAGES --}}
    {{-- @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif --}}

    {{-- @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <p class="font-semibold mb-1">Please correct the following:</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif --}}

    {{-- BILL SUMMARY --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Customer</p>
            <h3 class="text-lg font-bold text-gray-800 mt-1">
                {{ $temporarySale->customer->name ?? 'N/A' }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Bill Date</p>
            <h3 class="text-lg font-bold text-gray-800 mt-1">
                {{ \Carbon\Carbon::parse($temporarySale->sale_date)->format('d M Y') }}
            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Temporary Bill Total</p>
            <h3 class="text-2xl font-bold text-indigo-600 mt-1">
                Rs. {{ number_format($temporarySale->total_amount, 2) }}
            </h3>
        </div>

    </div>

    {{-- ADD PRODUCT --}}
    <div class="bg-white rounded-xl shadow p-5">

        <h2 class="text-lg font-bold text-gray-800 mb-4">
            Add Product
        </h2>

        <form method="POST"
              action="{{ url('/credits/temporary-sales/'.$temporarySale->id.'/items') }}"
              id="addProductForm">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <div class="md:col-span-2 relative">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Product
                    </label>

                    <input type="hidden" name="product_id" id="product_id" required>

                    <input type="text"
                           id="productSearch"
                           autocomplete="off"
                           placeholder="Search or select a product..."
                           @if($products->isEmpty()) disabled @endif
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                    <div id="productDropdown"
                         class="hidden absolute z-40 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">

                        @foreach($products as $product)
                            <button type="button"
                                    class="product-option w-full text-left px-4 py-2.5 hover:bg-indigo-50 border-b border-gray-100 last:border-0"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-unit="{{ $product->unit }}"
                                    data-price="{{ $product->selling_price }}"
                                    data-stock="{{ $product->stock }}">
                                <div class="font-medium text-gray-800">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">
                                    Stock: {{ $product->stock }}
                                    | Price: Rs. {{ number_format($product->selling_price, 2) }}
                                </div>
                            </button>
                        @endforeach

                        <div id="noProductFound" class="hidden px-4 py-3 text-sm text-gray-500 text-center">
                            No product found.
                        </div>
                    </div>

                    @if($products->isEmpty())
                        <p class="text-sm text-red-600 mt-1">
                            No products are currently available in stock.
                        </p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Quantity
                    </label>

                    <input type="number"
                           name="quantity"
                           id="quantity"
                           step="0.001"
                           min="0.001"
                           required
                           class="w-full rounded-lg border-gray-300"
                           placeholder="Quantity">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Unit
                    </label>

                    <input type="text"
                           name="unit"
                           id="unit"
                           required
                           readonly
                           class="w-full rounded-lg border-gray-300 bg-gray-100"
                           placeholder="Unit">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Selling Price
                    </label>

                    <input type="number"
                           name="unit_price"
                           id="unit_price"
                           step="0.01"
                           min="0"
                           required
                           class="w-full rounded-lg border-gray-300"
                           placeholder="Price">
                </div>

            </div>

            <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <p class="text-sm text-gray-500" id="availableStock">
                    Select a product to see available stock.
                </p>

                <button type="submit"
                        @if($products->isEmpty()) disabled @endif
                        class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">
                    Add to Temporary Bill
                </button>

            </div>

            <p class="text-xs text-gray-500 mt-3">
                Adding a product to this temporary bill does not deduct stock.
                Stock is deducted only after the sale is confirmed.
            </p>

        </form>

    </div>

    {{-- TEMPORARY BILL ITEMS --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="text-lg font-bold text-gray-800">
                Temporary Bill Products
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Product</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Quantity</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Unit</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Price</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($temporarySale->items as $item)

                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">
                                    {{ $item->product_name }}
                                </div>

                                @if(!$item->product_id)
                                    <span class="text-xs text-red-600">
                                        Product is not linked. Remove and add it again.
                                    </span>
                                @elseif(!$item->product || $item->product->stock <= 0)
                                    <span class="text-xs text-red-600">
                                        Out of Stock
                                    </span>
                                @else
                                    <span class="text-xs text-green-600">
                                        Available stock: {{ $item->product->stock }}
                                    </span>

                                    @if((float) $item->quantity > (float) $item->product->stock)
                                        <span class="block text-xs text-red-600">
                                            Not enough stock for this quantity.
                                        </span>
                                    @endif
                                @endif
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $item->quantity }}
                            </td>

                            <td class="px-4 py-3 text-gray-700">
                                {{ $item->unit }}
                            </td>

                            <td class="px-4 py-3 text-right text-gray-700">
                                Rs. {{ number_format($item->unit_price, 2) }}
                            </td>

                            <td class="px-4 py-3 text-right font-semibold text-gray-800">
                                Rs. {{ number_format($item->line_total, 2) }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-2">

                                    <button type="button"
                                            onclick="openEditModal(
                                                {{ $item->id }},
                                                {{ $item->product_id ?? 'null' }},
                                                {{ json_encode((string) $item->quantity) }},
                                                {{ json_encode((string) $item->unit_price) }}
                                            )"
                                            class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 text-sm">
                                        Edit
                                    </button>

                                    <form method="POST"
                                          action="{{ url('/credits/temporary-sales/'.$temporarySale->id.'/items/'.$item->id) }}"
                                          onsubmit="return confirm('Remove this product from the temporary bill?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 text-sm">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                                No products added to this temporary bill yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-right font-bold text-gray-800">
                            Grand Total
                        </td>

                        <td class="px-4 py-4 text-right font-bold text-indigo-600">
                            Rs. {{ number_format($temporarySale->total_amount, 2) }}
                        </td>

                        <td></td>
                    </tr>
                </tfoot>

            </table>

        </div>

    </div>

    {{-- CONFIRM SALE --}}
    <div class="bg-white rounded-xl shadow p-5">

        <h2 class="text-lg font-bold text-gray-800 mb-2">
            Confirm Sale
        </h2>

        <p class="text-sm text-gray-500 mb-5">
            Confirm the customer's purchase after checking the products and quantities.
            The system will check the latest available stock before completing the sale.
        </p>

        @if($temporarySale->items->isEmpty())

            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg p-4">
                Add at least one product before confirming this sale.
            </div>

        @else

            @if(!$allItemsLinked)
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-4">
                    One or more products are not linked to the product inventory.
                    Remove those items and add them again before confirming the sale.
                </div>
            @endif

            <form method="POST"
                  action="{{ route('credits.sales.store') }}"
                  id="confirmSaleForm">

                @csrf

                <input type="hidden"
                       name="temporary_sale_id"
                       value="{{ $temporarySale->id }}">

                <input type="hidden"
                       name="customer_id"
                       value="{{ $temporarySale->customer_id }}">

                <input type="hidden"
                       name="sale_date"
                       value="{{ $temporarySale->sale_date }}">

                @foreach($temporarySale->items as $index => $item)

                    <input type="hidden"
                           name="items[{{ $index }}][product_id]"
                           value="{{ $item->product_id }}">

                    <input type="hidden"
                           name="items[{{ $index }}][quantity]"
                           value="{{ $item->quantity }}">

                    <input type="hidden"
                           name="items[{{ $index }}][unit_price]"
                           value="{{ $item->unit_price }}">

                @endforeach

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    {{-- PAYMENT TYPE --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Payment Type
                        </label>

                        <select name="payment_type"
                                id="payment_type"
                                required
                                class="w-full rounded-lg border-gray-300">

                            <option value="credit">Credit / Udhar</option>
                            <option value="cash">Cash</option>
                            <option value="online">Online Payment</option>
                            <option value="partial">Partial Payment</option>

                        </select>
                    </div>

                    {{-- PAYMENT METHOD --}}
                    <div id="paymentMethodWrapper" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Payment Method
                        </label>

                        <select name="payment_method"
                                id="payment_method"
                                class="w-full rounded-lg border-gray-300">

                            <option value="">Select Method</option>
                            <option value="cash">Cash</option>
                            <option value="esewa">eSewa</option>
                            <option value="khalti">Khalti</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="other">Other</option>

                        </select>
                    </div>

                    {{-- PARTIAL PAYMENT AMOUNT --}}
                    <div id="paidAmountWrapper" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Amount Received
                        </label>

                        <input type="number"
                               name="amount_received"
                               id="amount_received"
                               min="0.01"
                               max="{{ $temporarySale->total_amount }}"
                               step="0.01"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="Enter amount received">
                    </div>

                    {{-- ONLINE PAYMENT REFERENCE --}}
                    <div id="referenceWrapper" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Transaction Reference
                        </label>

                        <input type="text"
                               name="payment_reference"
                               id="payment_reference"
                               class="w-full rounded-lg border-gray-300"
                               placeholder="Transaction ID / Reference">
                    </div>

                    {{-- PAYMENT NOTES --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Payment Notes
                        </label>

                        <textarea name="payment_notes"
                                  rows="2"
                                  class="w-full rounded-lg border-gray-300"
                                  placeholder="Optional payment notes"></textarea>
                    </div>

                    {{-- SALE NOTES --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Sale Notes
                        </label>

                        <textarea name="notes"
                                  rows="2"
                                  class="w-full rounded-lg border-gray-300"
                                  placeholder="Optional sale notes"></textarea>
                    </div>

                </div>

                <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <p class="text-sm text-gray-500">
                            Amount to confirm
                        </p>

                        <p class="text-2xl font-bold text-indigo-600">
                            Rs. {{ number_format($temporarySale->total_amount, 2) }}
                        </p>
                    </div>

                    <button type="submit"
                            @if(!$allItemsLinked) disabled @endif
                            onclick="return confirm('Are you sure you want to confirm this sale? The latest stock will be checked and deducted.')"
                            class="px-7 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 disabled:opacity-50 disabled:cursor-not-allowed">

                        Confirm Sale

                    </button>

                </div>

            </form>

        @endif

    </div>

</div>

{{-- EDIT PRODUCT MODAL --}}
<div id="editProductModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50 px-4">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg p-6">

        <div class="flex items-center justify-between mb-5">

            <h2 class="text-lg font-bold text-gray-800">
                Edit Bill Product
            </h2>

            <button type="button"
                    onclick="closeEditModal()"
                    class="text-gray-500 hover:text-gray-800 text-2xl">
                &times;
            </button>

        </div>

        <form method="POST"
              id="editProductForm"
              action="#">

            @csrf
            @method('PUT')

            <div class="space-y-4">

                <div class="relative">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Product
                    </label>

                    <input type="hidden" name="product_id" id="edit_product_id" required>

                    <input type="text"
                           id="editProductSearch"
                           autocomplete="off"
                           placeholder="Search or select a product..."
                           class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                    <div id="editProductDropdown"
                         class="hidden absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">

                        @foreach($allProducts as $product)
                            <button type="button"
                                    class="edit-product-option w-full text-left px-4 py-2.5 hover:bg-indigo-50 border-b border-gray-100 last:border-0"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-unit="{{ $product->unit }}"
                                    data-price="{{ $product->selling_price }}"
                                    data-stock="{{ $product->stock }}">
                                <div class="font-medium text-gray-800">{{ $product->name }}</div>
                                <div class="text-xs text-gray-500">
                                    @if($product->stock <= 0)
                                        <span class="text-red-600">Out of Stock</span>
                                    @else
                                        Stock: {{ $product->stock }}
                                    @endif
                                    | Price: Rs. {{ number_format($product->selling_price, 2) }}
                                </div>
                            </button>
                        @endforeach

                        <div id="editNoProductFound" class="hidden px-4 py-3 text-sm text-gray-500 text-center">
                            No product found.
                        </div>
                    </div>

                    <p id="editAvailableStock" class="text-xs text-gray-500 mt-1"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Quantity
                    </label>

                    <input type="number"
                           name="quantity"
                           id="edit_quantity"
                           step="0.001"
                           min="0.001"
                           required
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Unit
                    </label>

                    <input type="text"
                           name="unit"
                           id="edit_unit"
                           required
                           readonly
                           class="w-full rounded-lg border-gray-300 bg-gray-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Selling Price
                    </label>

                    <input type="number"
                           name="unit_price"
                           id="edit_unit_price"
                           step="0.01"
                           min="0"
                           required
                           class="w-full rounded-lg border-gray-300">
                </div>

            </div>

            <div class="flex justify-end gap-3 mt-6">

                <button type="button"
                        onclick="closeEditModal()"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Cancel
                </button>

                <button type="submit"
                        class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                    Update Product
                </button>

            </div>

        </form>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ADD PRODUCT SEARCHABLE DROPDOWN
    // ==========================================
    const productSearch = document.getElementById('productSearch');
    const productDropdown = document.getElementById('productDropdown');
    const productId = document.getElementById('product_id');
    const unitInput = document.getElementById('unit');
    const priceInput = document.getElementById('unit_price');
    const availableStock = document.getElementById('availableStock');
    const productOptions = document.querySelectorAll('.product-option');
    const noProductFound = document.getElementById('noProductFound');

    function filterProducts(search) {
        let found = false;
        search = search.toLowerCase().trim();

        productOptions.forEach(option => {
            const matches = option.dataset.name.toLowerCase().includes(search);
            option.classList.toggle('hidden', !matches);
            if (matches) found = true;
        });

        noProductFound.classList.toggle('hidden', found);
    }

    if (productSearch) {
        productSearch.addEventListener('focus', function () {
            productDropdown.classList.remove('hidden');
            filterProducts(this.value);
        });

        productSearch.addEventListener('input', function () {
            productId.value = '';
            unitInput.value = '';
            priceInput.value = '';
            availableStock.textContent = 'Select a product to see available stock.';
            productDropdown.classList.remove('hidden');
            filterProducts(this.value);
        });

        productOptions.forEach(option => {
            option.addEventListener('click', function () {
                productId.value = this.dataset.id;
                productSearch.value = this.dataset.name;
                unitInput.value = this.dataset.unit || '';
                priceInput.value = this.dataset.price || '';
                availableStock.textContent = 'Available stock: ' + (this.dataset.stock || '0');
                productDropdown.classList.add('hidden');
            });
        });

        document.addEventListener('click', function (event) {
            if (!productSearch.contains(event.target) && !productDropdown.contains(event.target)) {
                productDropdown.classList.add('hidden');
            }
        });
    }

    const addProductForm = document.getElementById('addProductForm');
    if (addProductForm) {
        addProductForm.addEventListener('submit', function (event) {
            if (!productId.value) {
                event.preventDefault();
                alert('Please select a product from the product list.');
                productSearch.focus();
            }
        });
    }

    // ==========================================
    // EDIT PRODUCT SEARCHABLE DROPDOWN
    // ==========================================
    const editProductSearch = document.getElementById('editProductSearch');
    const editProductDropdown = document.getElementById('editProductDropdown');
    const editProductId = document.getElementById('edit_product_id');
    const editProductOptions = document.querySelectorAll('.edit-product-option');
    const editUnit = document.getElementById('edit_unit');
    const editPrice = document.getElementById('edit_unit_price');
    const editStock = document.getElementById('editAvailableStock');
    const editNoProductFound = document.getElementById('editNoProductFound');

    function filterEditProducts(search) {
        let found = false;
        search = search.toLowerCase().trim();

        editProductOptions.forEach(option => {
            const matches = option.dataset.name.toLowerCase().includes(search);
            option.classList.toggle('hidden', !matches);
            if (matches) found = true;
        });

        editNoProductFound.classList.toggle('hidden', found);
    }

    if (editProductSearch) {
        editProductSearch.addEventListener('focus', function () {
            editProductDropdown.classList.remove('hidden');
            filterEditProducts(this.value);
        });

        editProductSearch.addEventListener('input', function () {
            editProductId.value = '';
            editUnit.value = '';
            editPrice.value = '';
            editStock.textContent = '';
            editProductDropdown.classList.remove('hidden');
            filterEditProducts(this.value);
        });

        editProductOptions.forEach(option => {
            option.addEventListener('click', function () {
                selectEditProduct(this);
                editProductDropdown.classList.add('hidden');
            });
        });

        document.addEventListener('click', function (event) {
            if (!editProductSearch.contains(event.target) && !editProductDropdown.contains(event.target)) {
                editProductDropdown.classList.add('hidden');
            }
        });
    }

    const editProductForm = document.getElementById('editProductForm');
    if (editProductForm) {
        editProductForm.addEventListener('submit', function (event) {
            if (!editProductId.value) {
                event.preventDefault();
                alert('Please select a product from the product list.');
                editProductSearch.focus();
            }
        });
    }

    // ==========================================
    // PAYMENT FIELDS
    // ==========================================
    const paymentType = document.getElementById('payment_type');
    const paymentMethodWrapper = document.getElementById('paymentMethodWrapper');
    const paidAmountWrapper = document.getElementById('paidAmountWrapper');
    const referenceWrapper = document.getElementById('referenceWrapper');
    const paymentMethod = document.getElementById('payment_method');
    const amountReceived = document.getElementById('amount_received');
    const paymentReference = document.getElementById('payment_reference');

    function updatePaymentFields() {
        if (!paymentType) return;

        const type = paymentType.value;

        paymentMethodWrapper.classList.toggle('hidden', type === 'credit');
        paidAmountWrapper.classList.toggle('hidden', type !== 'partial');
        referenceWrapper.classList.toggle('hidden', type !== 'online');

        paymentMethod.required = type === 'cash' || type === 'online' || type === 'partial';
        amountReceived.required = type === 'partial';
        paymentReference.required = type === 'online';

        if (type === 'credit') {
            paymentMethod.value = '';
            amountReceived.value = '';
            paymentReference.value = '';
        }

        if (type !== 'partial') amountReceived.value = '';
        if (type !== 'online') paymentReference.value = '';
        if (type === 'cash') paymentMethod.value = 'cash';
        if (type === 'online') paymentMethod.value = 'esewa';
    }

    if (paymentType) {
        paymentType.addEventListener('change', updatePaymentFields);
        updatePaymentFields();
    }
});

// Select an edit product and fill its details.
function selectEditProduct(option) {
    document.getElementById('edit_product_id').value = option.dataset.id;
    document.getElementById('editProductSearch').value = option.dataset.name;
    document.getElementById('edit_unit').value = option.dataset.unit || '';
    document.getElementById('edit_unit_price').value = option.dataset.price || '';

    const stock = Number(option.dataset.stock || 0);
    document.getElementById('editAvailableStock').textContent = stock > 0
        ? 'Available stock: ' + stock
        : 'Out of Stock — this item cannot be confirmed until stock is available.';
}

// OPEN EDIT MODAL
function openEditModal(itemId, productId, quantity, price) {
    const modal = document.getElementById('editProductModal');
    const form = document.getElementById('editProductForm');

    form.action = '/credits/temporary-sales/{{ $temporarySale->id }}/items/' + itemId;

    document.getElementById('edit_quantity').value = quantity;
    document.getElementById('edit_unit_price').value = price;

    const hiddenProductId = document.getElementById('edit_product_id');
    const searchInput = document.getElementById('editProductSearch');
    const options = document.querySelectorAll('.edit-product-option');

    let selectedOption = null;
    options.forEach(option => {
        if (String(option.dataset.id) === String(productId)) selectedOption = option;
    });

    if (selectedOption) {
        selectEditProduct(selectedOption);
    } else {
        hiddenProductId.value = '';
        searchInput.value = '';
        document.getElementById('edit_unit').value = '';
        document.getElementById('editAvailableStock').textContent =
            'Product not found. Please select another product.';
    }

    document.getElementById('editProductDropdown').classList.add('hidden');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

// CLOSE EDIT MODAL
function closeEditModal() {
    const modal = document.getElementById('editProductModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// CLOSE MODAL WHEN CLICKING OUTSIDE
const editModal = document.getElementById('editProductModal');
if (editModal) {
    editModal.addEventListener('click', function (event) {
        if (event.target === this) closeEditModal();
    });
}
</script>

@endsection
