@extends('layouts.credit')

@section('title', 'New Credit Sale')

@section('content')

@php
    $selectedCustomerId = old('customer_id', request('customer_id'));
    $selectedCustomer = $customers->firstWhere('id', $selectedCustomerId);

    $oldItems = old('items', [
        [
            'product_id' => '',
            'quantity' => 1,
            'unit_price' => '',
        ],
    ]);
@endphp

<div class="mx-auto max-w-5xl px-4 py-6">

    <a href="{{ route('credits.index') }}"
       class="text-sm font-medium text-blue-700 hover:underline">
        ← Back to dashboard
    </a>

    <div class="mt-4 rounded-xl bg-white p-5 shadow-sm sm:p-6">

        <h1 class="text-xl font-bold text-slate-800">
            New Transaction
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Select existing products, enter quantities and save your invoice.
            Stock will be deducted automatically after the invoice is saved.
        </p>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('credits.sales.store') }}"
              class="mt-6"
              id="saleForm">

            @csrf

            {{-- CUSTOMER AND SALE DATE --}}

            <div class="grid gap-5 sm:grid-cols-2">

                {{-- CUSTOMER SEARCH --}}
                <div class="relative">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Customer *
                    </label>

                    <input
                        type="hidden"
                        name="customer_id"
                        id="customerId"
                        value="{{ $selectedCustomerId }}"
                        required
                    >

                    <div class="relative">

                        <input
                            type="text"
                            id="customerSearch"
                            autocomplete="off"
                            placeholder="Type customer name or phone..."
                            value="{{ $selectedCustomer?->name ?? '' }}"
                            class="w-full rounded-lg border border-slate-300 py-3 pl-4 pr-10 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >

                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                            🔍
                        </span>

                    </div>

                    {{-- SELECTED CUSTOMER PREVIEW --}}
                    <div id="selectedCustomerPreview"
                         class="{{ $selectedCustomer ? '' : 'hidden' }} mt-2 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 p-3">

                        <img
                            id="selectedCustomerPhoto"
                            src="{{ $selectedCustomer && $selectedCustomer->photo ? \Illuminate\Support\Facades\Storage::url($selectedCustomer->photo) : '' }}"
                            alt="Customer"
                            class="{{ $selectedCustomer && $selectedCustomer->photo ? '' : 'hidden' }} h-10 w-10 rounded-full border border-slate-200 object-cover"
                        >

                        <div
                            id="selectedCustomerInitial"
                            class="{{ $selectedCustomer && $selectedCustomer->photo ? 'hidden' : '' }} flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700"
                        >
                            {{ $selectedCustomer ? strtoupper(substr($selectedCustomer->name, 0, 1)) : '' }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <p id="selectedCustomerName" class="font-semibold text-slate-800">
                                {{ $selectedCustomer?->name }}
                            </p>

                            <p id="selectedCustomerPhone" class="text-xs text-slate-500">
                                {{ $selectedCustomer?->phone }}
                            </p>
                        </div>

                        <span class="text-xs font-semibold text-green-700">
                            Selected
                        </span>

                    </div>

                    {{-- CUSTOMER DROPDOWN --}}
                    <div
                        id="customerDropdown"
                        class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-xl"
                    >

                        @forelse($customers as $customer)

                            @php
                                $photo = $customer->photo
                                    ? \Illuminate\Support\Facades\Storage::url($customer->photo)
                                    : null;

                                $initial = strtoupper(substr($customer->name, 0, 1));
                            @endphp

                            <button
                                type="button"
                                class="customer-option flex w-full items-center gap-3 border-b border-slate-100 px-4 py-3 text-left transition hover:bg-blue-50"
                                data-id="{{ $customer->id }}"
                                data-name="{{ $customer->name }}"
                                data-phone="{{ $customer->phone }}"
                                data-photo="{{ $photo }}"
                                data-search="{{ strtolower($customer->name . ' ' . $customer->phone) }}"
                            >

                                @if($photo)
                                    <img
                                        src="{{ $photo }}"
                                        alt="{{ $customer->name }}"
                                        class="h-10 w-10 rounded-full border border-slate-200 object-cover"
                                    >
                                @else
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                        {{ $initial }}
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-slate-800">
                                        {{ $customer->name }}
                                    </p>

                                    <p class="text-xs text-slate-500">
                                        {{ $customer->phone ?: 'No phone number' }}
                                    </p>
                                </div>

                                <span class="text-xs text-blue-600">
                                    Select
                                </span>

                            </button>

                        @empty

                            <div class="p-5 text-center text-sm text-slate-500">
                                No customers available.

                                <a href="{{ route('credits.customers.create') }}"
                                   class="font-semibold text-blue-600 hover:underline">
                                    Add customer
                                </a>
                            </div>

                        @endforelse

                        <div id="noCustomerFound"
                             class="hidden p-5 text-center text-sm text-slate-500">
                            No matching customer found.
                        </div>

                    </div>

                    @error('customer_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-slate-400">
                        Type a name or phone number to find a customer.
                    </p>

                </div>

                {{-- SALE DATE --}}
                <div>

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Sale Date *
                    </label>

                    <input
                        type="date"
                        name="sale_date"
                        value="{{ old('sale_date', now()->toDateString()) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                    @error('sale_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- PRODUCTS HEADER --}}

            <div class="mt-7 flex items-center justify-between">

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Products
                    </h2>

                    <p class="text-xs text-slate-500">
                        Select products from your existing inventory.
                    </p>
                </div>

                <button
                    type="button"
                    id="addRow"
                    class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50"
                >
                    + Add Product
                </button>

            </div>

            {{-- PRODUCT TABLE --}}

            <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">

                <table class="min-w-[850px] w-full text-sm">

                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                        <tr>
                            <th class="p-3">Product</th>
                            <th class="p-3">Available Stock</th>
                            <th class="p-3">Qty</th>
                            <th class="p-3">Unit</th>
                            <th class="p-3">Price / Qty</th>
                            <th class="p-3 text-right">Total</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>

                    <tbody id="itemsBody">

                        @foreach($oldItems as $index => $item)

                            @php
                                $selectedProduct = $products->firstWhere(
                                    'id',
                                    $item['product_id'] ?? null
                                );
                            @endphp

                            <tr class="item-row border-b">

                                <td class="p-2">

                                    <div class="product-picker relative w-64">
                                        <input
                                            type="hidden"
                                            name="items[{{ $index }}][product_id]"
                                            class="product-id"
                                            value="{{ $selectedProduct?->id ?? '' }}"
                                            required
                                        >

                                        <input
                                            type="text"
                                            class="product-search w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                            placeholder="Click to view products or type to search..."
                                            autocomplete="off"
                                            value="{{ $selectedProduct?->name ?? '' }}"
                                            {{ $products->isEmpty() ? 'disabled' : '' }}
                                        >
</div>

                                </td>

                                <td class="p-2">

                                    <span class="available-stock font-semibold text-blue-700">
                                        {{ $selectedProduct ? $selectedProduct->stock : '-' }}
                                    </span>

                                </td>

                                <td class="p-2">

                                    <input
                                        name="items[{{ $index }}][quantity]"
                                        type="number"
                                        min="0.01"
                                        step="0.01"
                                        max="{{ $selectedProduct ? $selectedProduct->stock : '' }}"
                                        value="{{ $item['quantity'] ?? 1 }}"
                                        required
                                        class="qty w-24 rounded-lg border-slate-300"
                                    >

                                </td>

                                <td class="p-2">

                                    <span class="product-unit text-slate-600">
                                        {{ $selectedProduct->unit ?? '-' }}
                                    </span>

                                </td>

                                <td class="p-2">

                                    <input
                                        name="items[{{ $index }}][unit_price]"
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value="{{ $item['unit_price'] ?? ($selectedProduct->selling_price ?? 0) }}"
                                        required
                                        class="price w-28 rounded-lg border-slate-300"
                                    >

                                </td>

                                <td class="p-2 text-right font-semibold line-total">
                                    0.00
                                </td>

                                <td class="p-2">

                                    <button
                                        type="button"
                                        class="remove-row text-red-600 hover:text-red-800"
                                    >
                                        Remove
                                    </button>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @if($products->isEmpty())
                <p class="mt-2 rounded-lg bg-yellow-50 p-3 text-sm text-yellow-700">
                    No products with available stock were found. Add stock through Purchase Management before creating a sale.
                </p>
            @endif

            <p class="mt-2 text-xs text-slate-500">
                Stock is checked again when you save the invoice. The sold quantity will then be deducted from inventory.
            </p>

            {{-- GRAND TOTAL --}}

            <div class="mt-5 flex justify-end">

                <div class="w-full max-w-xs rounded-lg bg-slate-50 p-4">

                    <div class="flex justify-between text-sm text-slate-500">
                        <span>Invoice Total</span>
                        <span>NPR</span>
                    </div>

                    <div class="mt-1 text-right text-2xl font-bold text-slate-800"
                         id="grandTotal">
                        0.00
                    </div>

                </div>

            </div>

            {{-- PAYMENT DETAILS --}}

            <div class="mt-6 rounded-xl border border-slate-200 p-5">

                <h2 class="font-semibold text-slate-800">
                    💳 Payment Details
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Select how the customer is paying for this invoice.
                </p>

                {{-- PAYMENT TYPE --}}
                <div class="mt-4">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Payment Type *
                    </label>

                    <select
                        name="payment_type"
                        id="paymentType"
                        required
                        class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >

                        <option value="cash" {{ old('payment_type', 'cash') == 'cash' ? 'selected' : '' }}>
                            Cash - Full Payment
                        </option>

                        <option value="online" {{ old('payment_type') == 'online' ? 'selected' : '' }}>
                            Online - Full Payment
                        </option>

                        <option value="partial" {{ old('payment_type') == 'partial' ? 'selected' : '' }}>
                            Partial Payment
                        </option>

                        <option value="credit" {{ old('payment_type') == 'credit' ? 'selected' : '' }}>
                            Credit - No Payment
                        </option>

                    </select>

                    @error('payment_type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- PAYMENT METHOD --}}
                <div id="paymentMethodSection" class="mt-4 hidden">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Payment Method *
                    </label>

                    <select
                        name="payment_method"
                        id="paymentMethod"
                        class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none"
                    >

                        <option value="">Select payment method</option>

                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>
                            Cash
                        </option>

                        <option value="esewa" {{ old('payment_method') == 'esewa' ? 'selected' : '' }}>
                            eSewa
                        </option>

                        <option value="khalti" {{ old('payment_method') == 'khalti' ? 'selected' : '' }}>
                            Khalti
                        </option>

                        <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>
                            Bank Transfer
                        </option>

                        <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>
                            Other
                        </option>

                    </select>

                    @error('payment_method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- PARTIAL PAYMENT AMOUNT --}}
                <div id="partialAmountSection" class="mt-4 hidden">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Amount Received (NPR) *
                    </label>

                    <input
                        type="number"
                        name="amount_received"
                        id="amountReceived"
                        min="0.01"
                        step="0.01"
                        value="{{ old('amount_received') }}"
                        placeholder="Enter received amount"
                        class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none"
                    >

                    @error('amount_received')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- PAYMENT REFERENCE --}}
                <div id="paymentReferenceSection" class="mt-4 hidden">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Transaction Reference (Optional)
                    </label>

                    <input
                        type="text"
                        name="payment_reference"
                        value="{{ old('payment_reference') }}"
                        placeholder="Transaction ID / Reference"
                        class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none"
                    >

                </div>

                {{-- PAYMENT NOTES --}}
                <div id="paymentNotesSection" class="mt-4 hidden">

                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Payment Notes (Optional)
                    </label>

                    <textarea
                        name="payment_notes"
                        rows="2"
                        placeholder="Enter payment details..."
                        class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none"
                    >{{ old('payment_notes') }}</textarea>

                </div>

                {{-- PAYMENT SUMMARY --}}
                <div class="mt-5 rounded-lg bg-slate-50 p-4">

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">
                            Invoice Total
                        </span>

                        <span class="font-semibold" id="paymentInvoiceTotal">
                            NPR 0.00
                        </span>
                    </div>

                    <div class="mt-3 flex justify-between text-sm">
                        <span class="text-green-700">
                            Amount Received
                        </span>

                        <span class="font-semibold text-green-700"
                              id="paymentReceived">
                            NPR 0.00
                        </span>
                    </div>

                    <div class="mt-3 flex justify-between border-t pt-3 text-lg font-bold">
                        <span>Remaining Credit</span>

                        <span id="remainingCredit" class="text-red-600">
                            NPR 0.00
                        </span>
                    </div>

                </div>

                <p class="mt-3 text-xs text-slate-500">
                    Only the unpaid amount will remain as customer credit.
                </p>

            </div>

            {{-- INVOICE NOTES --}}

            <div class="mt-5">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Invoice Notes (Optional)
                </label>

                <textarea
                    name="notes"
                    rows="2"
                    placeholder="Enter invoice notes..."
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                >{{ old('notes') }}</textarea>

            </div>

            {{-- FORM BUTTONS --}}

            <div class="mt-6 flex justify-end gap-2">

                <a
                    href="{{ route('credits.index') }}"
                    class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm hover:bg-slate-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    id="saveInvoiceButton"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                >
                    Save Invoice
                </button>

            </div>

        </form>

    </div>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // CUSTOMER SEARCH
    // ==========================================

    const customerSearch = document.getElementById('customerSearch');
    const customerId = document.getElementById('customerId');
    const customerDropdown = document.getElementById('customerDropdown');
    const customerOptions = document.querySelectorAll('.customer-option');
    const noCustomerFound = document.getElementById('noCustomerFound');

    const selectedPreview = document.getElementById('selectedCustomerPreview');
    const selectedPhoto = document.getElementById('selectedCustomerPhoto');
    const selectedInitial = document.getElementById('selectedCustomerInitial');
    const selectedName = document.getElementById('selectedCustomerName');
    const selectedPhone = document.getElementById('selectedCustomerPhone');

    function openCustomerDropdown() {
        customerDropdown.classList.remove('hidden');
        filterCustomers();
    }

    function closeCustomerDropdown() {
        customerDropdown.classList.add('hidden');
    }

    function filterCustomers() {

        const search = customerSearch.value.toLowerCase().trim();

        let visibleCount = 0;

        customerOptions.forEach(option => {

            const searchText = option.dataset.search || '';
            const matches = searchText.includes(search);

            option.classList.toggle('hidden', !matches);

            if (matches) {
                visibleCount++;
            }

        });

        noCustomerFound.classList.toggle('hidden', visibleCount > 0);
    }

    function selectCustomer(option) {

        const id = option.dataset.id;
        const name = option.dataset.name;
        const phone = option.dataset.phone || 'No phone number';
        const photo = option.dataset.photo || '';

        customerId.value = id;
        customerSearch.value = name;

        selectedName.textContent = name;
        selectedPhone.textContent = phone;

        if (photo) {

            selectedPhoto.src = photo;
            selectedPhoto.classList.remove('hidden');
            selectedInitial.classList.add('hidden');

        } else {

            selectedPhoto.classList.add('hidden');

            selectedInitial.textContent = name.charAt(0).toUpperCase();
            selectedInitial.classList.remove('hidden');

        }

        selectedPreview.classList.remove('hidden');

        closeCustomerDropdown();
    }

    customerSearch.addEventListener('focus', openCustomerDropdown);
    customerSearch.addEventListener('click', openCustomerDropdown);

    customerSearch.addEventListener('input', function () {

        customerId.value = '';
        selectedPreview.classList.add('hidden');

        openCustomerDropdown();
    });

    customerOptions.forEach(option => {

        option.addEventListener('click', function () {
            selectCustomer(this);
        });

    });

    document.addEventListener('click', function (event) {

        if (
            !customerSearch.contains(event.target) &&
            !customerDropdown.contains(event.target)
        ) {
            closeCustomerDropdown();
        }

    });


    // ==========================================
    // PRODUCT ROW MANAGEMENT + SEARCHABLE PICKER
    // ==========================================

    const body = document.getElementById('itemsBody');
    let rowIndex = {{ count($oldItems) }};

    const money = n => Number(n || 0).toFixed(2);

    // Product data is shared by every product row.
    const availableProducts = {{ \Illuminate\Support\Js::from(
        $products->map(fn ($product) => [
            'id' => (string) $product->id,
            'name' => $product->name,
            'stock' => (float) $product->stock,
            'unit' => $product->unit,
            'price' => (float) $product->selling_price,
        ])->values()
    ) }};

    function productOptionMarkup(product) {
        return `
            <button
                type="button"
                class="product-option w-full border-b border-slate-100 px-3 py-2 text-left transition hover:bg-blue-50 last:border-0"
                data-id="${escapeHtml(product.id)}"
                data-name="${escapeHtml(product.name)}"
                data-stock="${product.stock}"
                data-unit="${escapeHtml(product.unit || '')}"
                data-price="${product.price}"
                data-search="${escapeHtml(String(product.name).toLowerCase())}"
            >
                <span class="block text-sm font-semibold text-slate-800">
                    ${escapeHtml(product.name)}
                </span>
                <span class="block text-xs text-slate-500">
                    Stock: ${product.stock} | Price: NPR ${money(product.price)}
                </span>
            </button>
        `;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function renderProductDropdown() {
        if (!availableProducts.length) {
            return `
                <div class="px-3 py-3 text-center text-xs text-slate-500">
                    No products with available stock.
                </div>
            `;
        }

        return availableProducts.map(productOptionMarkup).join('') + `
            <div class="product-no-results hidden px-3 py-3 text-center text-xs text-slate-500">
                No matching product found.
            </div>
        `;
    }

    // Render the dropdown directly under document.body so the table's
    // overflow-x-auto container cannot clip or hide the product list.
    let activeProductPicker = null;
    let floatingProductDropdown = document.getElementById('floatingProductDropdown');

    if (!floatingProductDropdown) {
        floatingProductDropdown = document.createElement('div');
        floatingProductDropdown.id = 'floatingProductDropdown';
        floatingProductDropdown.className = 'hidden overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-2xl';
        floatingProductDropdown.style.position = 'fixed';
        floatingProductDropdown.style.zIndex = '99999';
        floatingProductDropdown.style.backgroundColor = '#ffffff';
        document.body.appendChild(floatingProductDropdown);
    }

    function positionProductDropdown() {
        if (!activeProductPicker || floatingProductDropdown.classList.contains('hidden')) return;

        const searchInput = activeProductPicker.querySelector('.product-search');
        if (!searchInput) return;

        const rect = searchInput.getBoundingClientRect();
        const gap = 4;
        const padding = 8;
        const below = window.innerHeight - rect.bottom - padding;
        const above = rect.top - padding;
        const openAbove = below < 180 && above > below;
        const available = Math.max(100, (openAbove ? above : below) - gap);

        floatingProductDropdown.style.left = `${Math.max(padding, rect.left)}px`;
        floatingProductDropdown.style.width = `${rect.width}px`;
        floatingProductDropdown.style.maxHeight = `${Math.min(256, available)}px`;

        if (openAbove) {
            floatingProductDropdown.style.top = 'auto';
            floatingProductDropdown.style.bottom = `${window.innerHeight - rect.top + gap}px`;
        } else {
            floatingProductDropdown.style.bottom = 'auto';
            floatingProductDropdown.style.top = `${rect.bottom + gap}px`;
        }
    }

    function openProductDropdown(picker) {
        if (!picker) return;

        activeProductPicker = picker;
        const searchInput = picker.querySelector('.product-search');

        // Rebuild from the shared product data every time a picker opens.
        floatingProductDropdown.innerHTML = renderProductDropdown();
        floatingProductDropdown.classList.remove('hidden');
        filterProductOptions(searchInput.value);
        positionProductDropdown();
    }

    function closeProductDropdown() {
        floatingProductDropdown.classList.add('hidden');
        floatingProductDropdown.innerHTML = '';
        activeProductPicker = null;
    }

    function filterProductOptions(searchValue = '') {
        const options = floatingProductDropdown.querySelectorAll('.product-option');
        const noResults = floatingProductDropdown.querySelector('.product-no-results');
        const search = String(searchValue || '').toLowerCase().trim();
        let visibleCount = 0;

        options.forEach(option => {
            const productName = (option.dataset.name || '').toLowerCase();
            const matches = search === '' || productName.includes(search);
            option.classList.toggle('hidden', !matches);
            if (matches) visibleCount++;
        });

        if (noResults) {
            noResults.classList.toggle('hidden', visibleCount > 0 || options.length === 0);
        }
    }

    function selectProduct(picker, option) {
        const row = picker.closest('.item-row');
        const productIdInput = picker.querySelector('.product-id');
        const searchInput = picker.querySelector('.product-search');

        productIdInput.value = option.dataset.id;
        searchInput.value = option.dataset.name;

        row.querySelector('.available-stock').textContent = option.dataset.stock;
        row.querySelector('.product-unit').textContent = option.dataset.unit || '-';

        const quantityInput = row.querySelector('.qty');
        quantityInput.max = option.dataset.stock;

        row.querySelector('.price').value = Number(option.dataset.price || 0).toFixed(2);

        calculate();
    }

    function updateProductRow(row, fillPrice = false) {
        const picker = row.querySelector('.product-picker');
        const productId = picker.querySelector('.product-id').value;
        const product = availableProducts.find(item => String(item.id) === String(productId));

        const stockDisplay = row.querySelector('.available-stock');
        const unitDisplay = row.querySelector('.product-unit');
        const quantityInput = row.querySelector('.qty');
        const priceInput = row.querySelector('.price');

        if (!product) {
            stockDisplay.textContent = '-';
            unitDisplay.textContent = '-';
            quantityInput.removeAttribute('max');

            if (fillPrice) priceInput.value = '';

            calculate();
            return;
        }

        stockDisplay.textContent = product.stock;
        unitDisplay.textContent = product.unit || '-';
        quantityInput.max = product.stock;

        if (fillPrice) {
            priceInput.value = Number(product.price || 0).toFixed(2);
        }

        calculate();
    }

    // Focus/click: show all products when the field is empty.
    body.addEventListener('focusin', function (event) {
        if (event.target.matches('.product-search')) {
            openProductDropdown(event.target.closest('.product-picker'));
        }
    });

    body.addEventListener('click', function (event) {
        if (event.target.matches('.product-search')) {
            openProductDropdown(event.target.closest('.product-picker'));
        }
    });

    // Typing filters the floating list and clears any previous selection.
    body.addEventListener('input', function (event) {
        if (!event.target.matches('.product-search')) return;

        const picker = event.target.closest('.product-picker');
        const row = picker.closest('.item-row');

        picker.querySelector('.product-id').value = '';
        row.querySelector('.available-stock').textContent = '-';
        row.querySelector('.product-unit').textContent = '-';
        row.querySelector('.qty').removeAttribute('max');

        if (activeProductPicker !== picker || floatingProductDropdown.classList.contains('hidden')) {
            openProductDropdown(picker);
        }

        filterProductOptions(event.target.value);
        positionProductDropdown();
        calculate();
    });

    // Select a product from the floating dropdown.
    floatingProductDropdown.addEventListener('click', function (event) {
        const option = event.target.closest('.product-option');
        if (!option || !activeProductPicker) return;

        const picker = activeProductPicker;
        selectProduct(picker, option);
        closeProductDropdown();
    });

    // Close only when the click is outside both the input picker and dropdown.
    document.addEventListener('click', function (event) {
        if (!activeProductPicker) return;

        if (
            !activeProductPicker.contains(event.target) &&
            !floatingProductDropdown.contains(event.target)
        ) {
            closeProductDropdown();
        }
    });

    // Keep the floating list aligned while the page or table scrolls.
    window.addEventListener('scroll', positionProductDropdown, true);
    window.addEventListener('resize', positionProductDropdown);


    // ==========================================
    // PAYMENT ELEMENTS
    // ==========================================


    const paymentType = document.getElementById('paymentType');
    const paymentMethod = document.getElementById('paymentMethod');
    const amountReceived = document.getElementById('amountReceived');

    const paymentMethodSection = document.getElementById('paymentMethodSection');
    const partialAmountSection = document.getElementById('partialAmountSection');
    const paymentReferenceSection = document.getElementById('paymentReferenceSection');
    const paymentNotesSection = document.getElementById('paymentNotesSection');

    const paymentInvoiceTotal = document.getElementById('paymentInvoiceTotal');
    const paymentReceived = document.getElementById('paymentReceived');
    const remainingCredit = document.getElementById('remainingCredit');


    // Initialize existing product rows only after payment elements exist.
    // updateProductRow() calls calculate(), which also updates payment totals.
    body.querySelectorAll('.item-row').forEach(row => {
        updateProductRow(row, false);
    });


    // ==========================================
    // PAYMENT CALCULATION
    // ==========================================

    function updatePaymentDetails(grand) {

        const type = paymentType.value;

        let received = 0;

        paymentMethodSection.classList.add('hidden');
        partialAmountSection.classList.add('hidden');
        paymentReferenceSection.classList.add('hidden');
        paymentNotesSection.classList.add('hidden');

        amountReceived.required = false;
        amountReceived.disabled = true;
        paymentMethod.required = false;

        if (type === 'cash') {

            received = grand;

        } else if (type === 'online') {

            received = grand;

            paymentMethodSection.classList.remove('hidden');
            paymentReferenceSection.classList.remove('hidden');
            paymentNotesSection.classList.remove('hidden');

            paymentMethod.required = true;

            if (
                !['esewa', 'khalti', 'bank', 'other'].includes(paymentMethod.value)
            ) {
                paymentMethod.value = 'esewa';
            }

        } else if (type === 'partial') {

            paymentMethodSection.classList.remove('hidden');
            partialAmountSection.classList.remove('hidden');
            paymentReferenceSection.classList.remove('hidden');
            paymentNotesSection.classList.remove('hidden');

            amountReceived.disabled = false;
            amountReceived.required = true;
            amountReceived.max = grand;

            paymentMethod.required = true;

            received = Math.min(
                Math.max(parseFloat(amountReceived.value) || 0, 0),
                grand
            );

        } else if (type === 'credit') {

            received = 0;
            paymentMethod.value = '';

        }

        const due = Math.max(0, grand - received);

        paymentInvoiceTotal.textContent = 'NPR ' + money(grand);
        paymentReceived.textContent = 'NPR ' + money(received);
        remainingCredit.textContent = 'NPR ' + money(due);

        if (due <= 0) {

            remainingCredit.classList.remove('text-red-600');
            remainingCredit.classList.add('text-green-700');

        } else {

            remainingCredit.classList.remove('text-green-700');
            remainingCredit.classList.add('text-red-600');

        }

    }


    // ==========================================
    // GRAND TOTAL CALCULATION
    // ==========================================

    function calculate() {

        let grand = 0;

        body.querySelectorAll('.item-row').forEach(row => {

            const qty = parseFloat(row.querySelector('.qty').value) || 0;
            const price = parseFloat(row.querySelector('.price').value) || 0;

            const total = qty * price;

            row.querySelector('.line-total').textContent = money(total);

            grand += total;

        });

        grand = Math.round((grand + Number.EPSILON) * 100) / 100;

        document.getElementById('grandTotal').textContent = money(grand);

        updatePaymentDetails(grand);
    }


    // ==========================================
    // ADD PRODUCT ROW
    // ==========================================

    function addRow() {

        const tr = document.createElement('tr');
        tr.className = 'item-row border-b';

        tr.innerHTML = `
            <td class="p-2">
                <div class="product-picker relative w-64">
                    <input
                        type="hidden"
                        name="items[${rowIndex}][product_id]"
                        class="product-id"
                        required
                    >

                    <input
                        type="text"
                        class="product-search w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        placeholder="Click to view products or type to search..."
                        autocomplete="off"
                        ${availableProducts.length ? '' : 'disabled'}
                    >
</div>
            </td>

            <td class="p-2">
                <span class="available-stock font-semibold text-blue-700">-</span>
            </td>

            <td class="p-2">
                <input
                    name="items[${rowIndex}][quantity]"
                    type="number"
                    min="0.01"
                    step="0.01"
                    required
                    value="1"
                    class="qty w-24 rounded-lg border-slate-300"
                >
            </td>

            <td class="p-2">
                <span class="product-unit text-slate-600">-</span>
            </td>

            <td class="p-2">
                <input
                    name="items[${rowIndex}][unit_price]"
                    type="number"
                    min="0"
                    step="0.01"
                    required
                    value="0"
                    class="price w-28 rounded-lg border-slate-300"
                >
            </td>

            <td class="p-2 text-right font-semibold line-total">
                0.00
            </td>

            <td class="p-2">
                <button type="button" class="remove-row text-red-600 hover:text-red-800">
                    Remove
                </button>
            </td>
        `;

        body.appendChild(tr);
        rowIndex++;
        calculate();
    }

    document.getElementById('addRow').addEventListener('click', addRow);


    // ==========================================
    // PRODUCT ROW INPUT EVENTS
    // ==========================================

    body.addEventListener('change', function (event) {
        if (event.target.matches('.qty, .price')) {
            calculate();
        }
    });




    // ==========================================
    // REMOVE PRODUCT ROW
    // ==========================================

    body.addEventListener('click', function (event) {

        if (event.target.matches('.remove-row')) {

            if (body.querySelectorAll('.item-row').length > 1) {

                event.target.closest('.item-row').remove();

                calculate();

            }

        }

    });


    // ==========================================
    // PAYMENT INPUT EVENTS
    // ==========================================

    paymentType.addEventListener('change', function () {
        calculate();
    });

    paymentMethod.addEventListener('change', function () {
        calculate();
    });

    amountReceived.addEventListener('input', function () {
        calculate();
    });


    // ==========================================
    // FORM VALIDATION
    // ==========================================

    document.getElementById('saleForm').addEventListener('submit', function (event) {

        if (!customerId.value) {

            event.preventDefault();

            customerSearch.focus();

            openCustomerDropdown();

            alert('Please select a customer.');

            return;
        }

        const grand = parseFloat(
            document.getElementById('grandTotal').textContent
        ) || 0;

        if (grand <= 0) {

            event.preventDefault();

            alert('Please add at least one product with a valid amount.');

            return;
        }

        // Check product selections and quantities.

        const rows = body.querySelectorAll('.item-row');

        for (const row of rows) {

            const productSelect = row.querySelector('.product-id');
            const quantityInput = row.querySelector('.qty');
            const quantity = parseFloat(quantityInput.value) || 0;

            if (!productSelect.value) {

                event.preventDefault();

                alert('Please select a product in every product row.');

                productSelect.focus();

                return;
            }

            if (quantity <= 0) {

                event.preventDefault();

                alert('Please enter a valid product quantity.');

                quantityInput.focus();

                return;
            }

            if (quantity > (parseFloat(quantityInput.max) || 0)) {

                event.preventDefault();

                alert('The quantity cannot exceed the available stock.');

                quantityInput.focus();

                return;
            }

        }

        if (paymentType.value === 'partial') {

            const received = parseFloat(amountReceived.value) || 0;

            if (received <= 0 || received > grand) {

                event.preventDefault();

                alert('Please enter a valid partial payment amount.');

                amountReceived.focus();

                return;
            }

            if (!paymentMethod.value) {

                event.preventDefault();

                alert('Please select a payment method.');

                paymentMethod.focus();

                return;
            }

        }

        if (paymentType.value === 'online' && !paymentMethod.value) {

            event.preventDefault();

            alert('Please select an online payment method.');

            paymentMethod.focus();

            return;
        }

        // Prevent accidental double submission.

        const saveButton = document.getElementById('saveInvoiceButton');

        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';

    });


    // ==========================================
    // INITIAL CALCULATION
    // ==========================================

    calculate();

});
</script>

@endpush
