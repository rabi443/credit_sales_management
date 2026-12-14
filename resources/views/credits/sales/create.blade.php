@extends('layouts.credit')

@section('title', 'New Credit Sale')

@section('content')
    @php
        $selectedCustomerId = old('customer_id', request('customer_id'));
        $selectedCustomer = $customers->firstWhere('id', $selectedCustomerId);

        $oldItems = old('items', [
            ['product_id' => '', 'quantity' => 1, 'unit_price' => ''],
        ]);
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-6">
        <a href="{{ route('credits.index') }}" class="text-sm font-medium text-blue-700 hover:underline">
            ← Back to dashboard
        </a>

        <div class="mt-4 rounded-xl bg-white p-5 shadow-sm sm:p-6">
            <h1 class="text-xl font-bold text-slate-800">New Transaction</h1>
            <p class="mt-1 text-sm text-slate-500">
                Select existing products, enter quantities and save your invoice.
                Stock will be deducted automatically after the invoice is saved.
            </p>

            @if ($errors->any())
                <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('credits.sales.store') }}" class="mt-6" id="saleForm">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    {{-- CUSTOMER SEARCH --}}
                    <div class="relative">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Customer *</label>
                        <input type="hidden" name="customer_id" id="customerId" value="{{ $selectedCustomerId }}" required>

                        <div class="relative">
                            <input type="text" id="customerSearch" autocomplete="off"
                                placeholder="Type customer name or phone..."
                                value="{{ $selectedCustomer?->name ?? '' }}"
                                class="w-full rounded-lg border border-slate-300 py-3 pl-4 pr-10 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
                        </div>

                        <div id="selectedCustomerPreview"
                            class="{{ $selectedCustomer ? '' : 'hidden' }} mt-2 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 p-3">
                            <img id="selectedCustomerPhoto"
                                src="{{ $selectedCustomer && $selectedCustomer->photo ? \Illuminate\Support\Facades\Storage::url($selectedCustomer->photo) : '' }}"
                                alt="Customer"
                                class="{{ $selectedCustomer && $selectedCustomer->photo ? '' : 'hidden' }} h-10 w-10 rounded-full border border-slate-200 object-cover">
                            <div id="selectedCustomerInitial"
                                class="{{ $selectedCustomer && $selectedCustomer->photo ? 'hidden' : '' }} flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                {{ $selectedCustomer ? strtoupper(substr($selectedCustomer->name, 0, 1)) : '' }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p id="selectedCustomerName" class="font-semibold text-slate-800">{{ $selectedCustomer?->name }}</p>
                                <p id="selectedCustomerPhone" class="text-xs text-slate-500">{{ $selectedCustomer?->phone }}</p>
                            </div>
                            <span class="text-xs font-semibold text-green-700">Selected</span>
                        </div>

                        <div id="customerDropdown"
                            class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-72 overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-xl">
                            @forelse($customers as $customer)
                                @php
                                    $photo = $customer->photo
                                        ? \Illuminate\Support\Facades\Storage::url($customer->photo)
                                        : null;
                                    $initial = strtoupper(substr($customer->name, 0, 1));
                                @endphp
                                <button type="button"
                                    class="customer-option flex w-full items-center gap-3 border-b border-slate-100 px-4 py-3 text-left transition hover:bg-blue-50"
                                    data-id="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-phone="{{ $customer->phone }}"
                                    data-photo="{{ $photo }}"
                                    data-search="{{ strtolower($customer->name . ' ' . $customer->phone) }}">
                                    @if ($photo)
                                        <img src="{{ $photo }}" alt="{{ $customer->name }}"
                                            class="h-10 w-10 rounded-full border border-slate-200 object-cover">
                                    @else
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                            {{ $initial }}
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-slate-800">{{ $customer->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $customer->phone ?: 'No phone number' }}</p>
                                    </div>
                                    <span class="text-xs text-blue-600">Select</span>
                                </button>
                            @empty
                                <div class="p-5 text-center text-sm text-slate-500">
                                    No customers available.
                                    <a href="{{ route('credits.customers.create') }}" class="font-semibold text-blue-600 hover:underline">Add customer</a>
                                </div>
                            @endforelse
                            <div id="noCustomerFound" class="hidden p-5 text-center text-sm text-slate-500">
                                No matching customer found.
                            </div>
                        </div>

                        @error('customer_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-400">Type a name or phone number to find a customer.</p>
                    </div>

                    {{-- SALE DATE --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Sale Date *</label>
                        <input type="date" name="sale_date" value="{{ old('sale_date', now()->toDateString()) }}" required
                            class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        @error('sale_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- PRODUCTS --}}
                <div class="mt-7 flex items-center justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-800">Products</h2>
                        <p class="text-xs text-slate-500">Click a product field to view all available products, or type to search.</p>
                    </div>
                    <button type="button" id="addRow"
                        class="rounded-lg border border-blue-200 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-50">
                        + Add Product
                    </button>
                </div>

                <div class="mt-3 overflow-x-auto rounded-lg border border-slate-200">
                    <table class="min-w-[900px] w-full text-sm">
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
                            @foreach ($oldItems as $index => $item)
                                @php
                                    $selectedProduct = $products->firstWhere('id', $item['product_id'] ?? null);
                                    $selectedProductImage = $selectedProduct && $selectedProduct->image_path
                                        ? \Illuminate\Support\Facades\Storage::url($selectedProduct->image_path)
                                        : '';
                                @endphp
                                <tr class="item-row border-b">
                                    <td class="p-2">
                                        <div class="product-picker relative w-64">
                                            <input type="hidden" name="items[{{ $index }}][product_id]"
                                                class="product-id" value="{{ $selectedProduct?->id ?? '' }}" required>
                                            <input type="text"
                                                class="product-search w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                                placeholder="Click to view products or type to search..."
                                                autocomplete="off" value="{{ $selectedProduct?->name ?? '' }}"
                                                {{ $products->isEmpty() ? 'disabled' : '' }}>
                                            <div class="selected-product-preview {{ $selectedProduct ? '' : 'hidden' }} mt-2 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                                                <img class="selected-product-image {{ $selectedProductImage ? '' : 'hidden' }} h-10 w-10 rounded-md border object-cover"
                                                    src="{{ $selectedProductImage }}" alt="Product">
                                                <div class="selected-product-placeholder {{ $selectedProductImage ? 'hidden' : '' }} flex h-10 w-10 items-center justify-center rounded-md bg-slate-200 text-lg">📦</div>
                                                <div class="min-w-0">
                                                    <p class="selected-product-name truncate text-xs font-semibold text-slate-700">{{ $selectedProduct?->name }}</p>
                                                    <p class="selected-product-meta text-[11px] text-slate-500">
                                                        {{ $selectedProduct ? 'NPR ' . number_format((float) $selectedProduct->selling_price, 2) : '' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-2"><span class="available-stock font-semibold text-blue-700">{{ $selectedProduct ? $selectedProduct->stock : '-' }}</span></td>
                                    <td class="p-2">
                                        <input name="items[{{ $index }}][quantity]" type="number" min="0.01" step="0.01"
                                            max="{{ $selectedProduct ? $selectedProduct->stock : '' }}"
                                            value="{{ $item['quantity'] ?? 1 }}" required class="qty w-24 rounded-lg border-slate-300">
                                    </td>
                                    <td class="p-2"><span class="product-unit text-slate-600">{{ $selectedProduct->unit ?? '-' }}</span></td>
                                    <td class="p-2">
                                        <input name="items[{{ $index }}][unit_price]" type="number" min="0" step="0.01"
                                            value="{{ $item['unit_price'] ?? ($selectedProduct->selling_price ?? 0) }}"
                                            required class="price w-28 rounded-lg border-slate-300">
                                    </td>
                                    <td class="p-2 text-right font-semibold line-total">0.00</td>
                                    <td class="p-2">
                                        <button type="button" class="remove-row text-red-600 hover:text-red-800">Remove</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($products->isEmpty())
                    <p class="mt-2 rounded-lg bg-yellow-50 p-3 text-sm text-yellow-700">
                        No products with available stock were found. Add stock through Purchase Management before creating a sale.
                    </p>
                @endif
                <p class="mt-2 text-xs text-slate-500">
                    Stock is checked again when you save the invoice. The sold quantity will then be deducted from inventory.
                </p>

                <div class="mt-5 flex justify-end">
                    <div class="w-full max-w-xs rounded-lg bg-slate-50 p-4">
                        <div class="flex justify-between text-sm text-slate-500"><span>Invoice Total</span><span>NPR</span></div>
                        <div class="mt-1 text-right text-2xl font-bold text-slate-800" id="grandTotal">0.00</div>
                    </div>
                </div>

                {{-- PAYMENT DETAILS --}}
                <div class="mt-6 rounded-xl border border-slate-200 p-5">
                    <h2 class="font-semibold text-slate-800">💳 Payment Details</h2>
                    <p class="mt-1 text-xs text-slate-500">Select how the customer is paying for this invoice.</p>

                    <div class="mt-4">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Payment Type *</label>
                        <select name="payment_type" id="paymentType" required
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="cash" {{ old('payment_type', 'cash') == 'cash' ? 'selected' : '' }}>Cash - Full Payment</option>
                            <option value="online" {{ old('payment_type') == 'online' ? 'selected' : '' }}>Online - Full Payment</option>
                            <option value="partial" {{ old('payment_type') == 'partial' ? 'selected' : '' }}>Partial Payment</option>
                            <option value="credit" {{ old('payment_type') == 'credit' ? 'selected' : '' }}>Credit - No Payment</option>
                        </select>
                        @error('payment_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div id="paymentMethodSection" class="mt-4 hidden">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Payment Method *</label>
                        <select name="payment_method" id="paymentMethod"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none">
                            <option value="">Select payment method</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="esewa" {{ old('payment_method') == 'esewa' ? 'selected' : '' }}>eSewa</option>
                            <option value="khalti" {{ old('payment_method') == 'khalti' ? 'selected' : '' }}>Khalti</option>
                            <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('payment_method') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div id="partialAmountSection" class="mt-4 hidden">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Amount Received (NPR) *</label>
                        <input type="number" name="amount_received" id="amountReceived" min="0.01" step="0.01"
                            value="{{ old('amount_received') }}" placeholder="Enter received amount"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none">
                        @error('amount_received') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div id="paymentReferenceSection" class="mt-4 hidden">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Transaction Reference (Optional)</label>
                        <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                            placeholder="Transaction ID / Reference"
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none">
                    </div>

                    <div id="paymentNotesSection" class="mt-4 hidden">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Payment Notes (Optional)</label>
                        <textarea name="payment_notes" rows="2" placeholder="Enter payment details..."
                            class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none">{{ old('payment_notes') }}</textarea>
                    </div>

                    <div class="mt-5 rounded-lg bg-slate-50 p-4">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Invoice Total</span>
                            <span class="font-semibold" id="paymentInvoiceTotal">NPR 0.00</span>
                        </div>
                        <div class="mt-3 flex justify-between text-sm">
                            <span class="text-green-700">Amount Received</span>
                            <span class="font-semibold text-green-700" id="paymentReceived">NPR 0.00</span>
                        </div>
                        <div class="mt-3 flex justify-between border-t pt-3 text-lg font-bold">
                            <span>Remaining Credit</span>
                            <span id="remainingCredit" class="text-red-600">NPR 0.00</span>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500">Only the unpaid amount will remain as customer credit.</p>
                </div>

                <div class="mt-5">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Invoice Notes (Optional)</label>
                    <textarea name="notes" rows="2" placeholder="Enter invoice notes..."
                        class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('credits.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm hover:bg-slate-50">Cancel</a>
                    <button type="submit" id="saveInvoiceButton"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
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
    // ---------------- CUSTOMER SEARCH ----------------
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
        let visible = 0;

        customerOptions.forEach(option => {
            const matches = (option.dataset.search || '').includes(search);
            option.classList.toggle('hidden', !matches);
            if (matches) visible++;
        });

        if (noCustomerFound) noCustomerFound.classList.toggle('hidden', visible > 0);
    }

    function selectCustomer(option) {
        const name = option.dataset.name || '';
        const photo = option.dataset.photo || '';

        customerId.value = option.dataset.id;
        customerSearch.value = name;
        selectedName.textContent = name;
        selectedPhone.textContent = option.dataset.phone || 'No phone number';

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

    customerDropdown.addEventListener('click', function (event) {
        const option = event.target.closest('.customer-option');
        if (option) selectCustomer(option);
    });

    document.addEventListener('click', function (event) {
        if (!customerSearch.contains(event.target) && !customerDropdown.contains(event.target)) {
            closeCustomerDropdown();
        }
    });

    // ---------------- PRODUCT DATA + SEARCHABLE PICKER ----------------
    const body = document.getElementById('itemsBody');
    let rowIndex = {{ count($oldItems) }};
    const money = value => Number(value || 0).toFixed(2);

    // Product image_path is expected to be the path saved on the public storage disk.
    const availableProducts = {{ \Illuminate\Support\Js::from(
        $products->map(fn ($product) => [
            'id' => (string) $product->id,
            'name' => $product->name,
            'stock' => (float) $product->stock,
            'unit' => $product->unit,
            'price' => (float) $product->selling_price,
            'image' => $product->image_path
                ? \Illuminate\Support\Facades\Storage::url($product->image_path)
                : null,
        ])->values()
    ) }};

    const dropdown = document.createElement('div');
    dropdown.id = 'productSearchDropdown';
    dropdown.className = 'hidden overflow-y-auto rounded-lg border border-slate-200 bg-white shadow-2xl';
    Object.assign(dropdown.style, {
        position: 'fixed',
        zIndex: '100000',
        background: '#fff',
        maxHeight: '300px'
    });
    document.body.appendChild(dropdown);

    let activePicker = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[char]);
    }

    function productMarkup(product) {
        const image = product.image
            ? `<img src="${escapeHtml(product.image)}" alt="" class="h-11 w-11 shrink-0 rounded-md border border-slate-200 object-cover" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">`
            : '';
        const placeholder = `<div class="h-11 w-11 shrink-0 items-center justify-center rounded-md bg-slate-100 text-xl ${product.image ? 'hidden' : 'flex'}">📦</div>`;

        return `
            <button type="button"
                class="product-option flex w-full items-center gap-3 border-b border-slate-100 px-3 py-2 text-left last:border-0 hover:bg-blue-50"
                data-id="${escapeHtml(product.id)}">
                ${image}${placeholder}
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-slate-800">${escapeHtml(product.name)}</span>
                    <span class="block text-xs text-slate-500">Stock: ${escapeHtml(product.stock)} ${escapeHtml(product.unit || '')} · NPR ${money(product.price)}</span>
                </span>
                <span class="shrink-0 text-xs font-medium text-blue-600">Select</span>
            </button>`;
    }

    function positionDropdown() {
        if (!activePicker || dropdown.classList.contains('hidden')) return;
        const input = activePicker.querySelector('.product-search');
        if (!input) return;

        const rect = input.getBoundingClientRect();
        const margin = 8;
        const width = Math.min(Math.max(rect.width, 260), window.innerWidth - margin * 2);
        const left = Math.min(Math.max(margin, rect.left), window.innerWidth - width - margin);
        const below = window.innerHeight - rect.bottom - margin;
        const above = rect.top - margin;
        const openAbove = below < 180 && above > below;
        const maxHeight = Math.max(120, Math.min(300, (openAbove ? above : below) - 6));

        dropdown.style.left = `${left}px`;
        dropdown.style.width = `${width}px`;
        dropdown.style.maxHeight = `${maxHeight}px`;
        dropdown.style.top = openAbove ? 'auto' : `${rect.bottom + 6}px`;
        dropdown.style.bottom = openAbove ? `${window.innerHeight - rect.top + 6}px` : 'auto';
    }

    function filterProducts(searchText) {
        const search = String(searchText || '').trim().toLowerCase();
        const options = dropdown.querySelectorAll('.product-option');
        let visible = 0;

        options.forEach(option => {
            const product = availableProducts.find(item => String(item.id) === String(option.dataset.id));
            const matches = product && product.name.toLowerCase().includes(search);
            option.classList.toggle('hidden', !matches);
            if (matches) visible++;
        });

        const empty = dropdown.querySelector('.product-no-results');
        if (empty) empty.classList.toggle('hidden', visible > 0);
    }

    function openProductDropdown(picker) {
        if (!picker) return;
        activePicker = picker;

        dropdown.innerHTML = availableProducts.length
            ? availableProducts.map(productMarkup).join('') +
                '<div class="product-no-results hidden px-3 py-4 text-center text-sm text-slate-500">No matching product found.</div>'
            : '<div class="px-3 py-4 text-center text-sm text-slate-500">No products with available stock.</div>';

        dropdown.classList.remove('hidden');
        filterProducts(picker.querySelector('.product-search').value);
        positionDropdown();
    }

    function closeProductDropdown() {
        dropdown.classList.add('hidden');
        activePicker = null;
    }

    function updateSelectedProductPreview(row, product) {
        const preview = row.querySelector('.selected-product-preview');
        const image = row.querySelector('.selected-product-image');
        const placeholder = row.querySelector('.selected-product-placeholder');
        const name = row.querySelector('.selected-product-name');
        const meta = row.querySelector('.selected-product-meta');

        if (!product) {
            preview.classList.add('hidden');
            return;
        }

        preview.classList.remove('hidden');
        name.textContent = product.name;
        meta.textContent = `NPR ${money(product.price)} · ${product.stock} ${product.unit || ''} available`;

        if (product.image) {
            image.src = product.image;
            image.classList.remove('hidden');
            placeholder.classList.add('hidden');
            image.onerror = function () {
                image.classList.add('hidden');
                placeholder.classList.remove('hidden');
            };
        } else {
            image.removeAttribute('src');
            image.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }

    function selectProduct(picker, product) {
        const row = picker.closest('.item-row');
        if (!row || !product) return;

        picker.querySelector('.product-id').value = product.id;
        picker.querySelector('.product-search').value = product.name;

        row.querySelector('.available-stock').textContent = product.stock;
        row.querySelector('.product-unit').textContent = product.unit || '-';

        const quantity = row.querySelector('.qty');
        quantity.max = product.stock;

        row.querySelector('.price').value = money(product.price);
        updateSelectedProductPreview(row, product);
        calculate();
        closeProductDropdown();
    }

    // Event delegation makes the picker work for the first row and all rows added later.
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

    body.addEventListener('input', function (event) {
        if (!event.target.matches('.product-search')) return;

        const picker = event.target.closest('.product-picker');
        const row = picker.closest('.item-row');

        picker.querySelector('.product-id').value = '';
        row.querySelector('.available-stock').textContent = '-';
        row.querySelector('.product-unit').textContent = '-';
        row.querySelector('.qty').removeAttribute('max');
        row.querySelector('.selected-product-preview').classList.add('hidden');

        if (activePicker !== picker || dropdown.classList.contains('hidden')) {
            openProductDropdown(picker);
        } else {
            filterProducts(event.target.value);
            positionDropdown();
        }
        calculate();
    });

    dropdown.addEventListener('click', function (event) {
        const option = event.target.closest('.product-option');
        if (!option || !activePicker) return;

        const product = availableProducts.find(item => String(item.id) === String(option.dataset.id));
        selectProduct(activePicker, product);
    });

    document.addEventListener('click', function (event) {
        if (!activePicker) return;
        if (!activePicker.contains(event.target) && !dropdown.contains(event.target)) {
            closeProductDropdown();
        }
    });

    window.addEventListener('scroll', positionDropdown, true);
    window.addEventListener('resize', positionDropdown);

    // ---------------- PAYMENT + TOTAL CALCULATIONS ----------------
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
            if (!['esewa', 'khalti', 'bank', 'other', 'cash'].includes(paymentMethod.value)) {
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
            received = Math.min(Math.max(parseFloat(amountReceived.value) || 0, 0), grand);
        } else if (type === 'credit') {
            paymentMethod.value = '';
        }

        const due = Math.max(0, grand - received);
        paymentInvoiceTotal.textContent = 'NPR ' + money(grand);
        paymentReceived.textContent = 'NPR ' + money(received);
        remainingCredit.textContent = 'NPR ' + money(due);
        remainingCredit.classList.toggle('text-green-700', due <= 0);
        remainingCredit.classList.toggle('text-red-600', due > 0);
    }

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

    // Initialize product details and previews for rows restored after validation errors.
    body.querySelectorAll('.item-row').forEach(row => {
        const id = row.querySelector('.product-id').value;
        const product = availableProducts.find(item => String(item.id) === String(id));

        if (product) {
            row.querySelector('.available-stock').textContent = product.stock;
            row.querySelector('.product-unit').textContent = product.unit || '-';
            row.querySelector('.qty').max = product.stock;
            updateSelectedProductPreview(row, product);
        } else {
            row.querySelector('.selected-product-preview').classList.add('hidden');
        }
    });

    // ---------------- ADD / REMOVE ROWS ----------------
    function addRow() {
        const tr = document.createElement('tr');
        tr.className = 'item-row border-b';
        tr.innerHTML = `
            <td class="p-2">
                <div class="product-picker relative w-64">
                    <input type="hidden" name="items[${rowIndex}][product_id]" class="product-id" required>
                    <input type="text" class="product-search w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        placeholder="Click to view products or type to search..." autocomplete="off"
                        ${availableProducts.length ? '' : 'disabled'}>
                    <div class="selected-product-preview hidden mt-2 flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2">
                        <img class="selected-product-image hidden h-10 w-10 rounded-md border object-cover" src="" alt="Product">
                        <div class="selected-product-placeholder flex h-10 w-10 items-center justify-center rounded-md bg-slate-200 text-lg">📦</div>
                        <div class="min-w-0">
                            <p class="selected-product-name truncate text-xs font-semibold text-slate-700"></p>
                            <p class="selected-product-meta text-[11px] text-slate-500"></p>
                        </div>
                    </div>
                </div>
            </td>
            <td class="p-2"><span class="available-stock font-semibold text-blue-700">-</span></td>
            <td class="p-2"><input name="items[${rowIndex}][quantity]" type="number" min="0.01" step="0.01" value="1" required class="qty w-24 rounded-lg border-slate-300"></td>
            <td class="p-2"><span class="product-unit text-slate-600">-</span></td>
            <td class="p-2"><input name="items[${rowIndex}][unit_price]" type="number" min="0" step="0.01" value="0" required class="price w-28 rounded-lg border-slate-300"></td>
            <td class="p-2 text-right font-semibold line-total">0.00</td>
            <td class="p-2"><button type="button" class="remove-row text-red-600 hover:text-red-800">Remove</button></td>
        `;
        body.appendChild(tr);
        rowIndex++;
        calculate();
    }

    document.getElementById('addRow').addEventListener('click', addRow);

    body.addEventListener('input', function (event) {
        if (event.target.matches('.qty, .price')) calculate();
    });

    body.addEventListener('change', function (event) {
        if (event.target.matches('.qty, .price')) calculate();
    });

    body.addEventListener('click', function (event) {
        if (event.target.matches('.remove-row') && body.querySelectorAll('.item-row').length > 1) {
            const row = event.target.closest('.item-row');
            if (activePicker && row.contains(activePicker)) closeProductDropdown();
            row.remove();
            calculate();
        }
    });

    paymentType.addEventListener('change', calculate);
    paymentMethod.addEventListener('change', calculate);
    amountReceived.addEventListener('input', calculate);

    // ---------------- FORM VALIDATION ----------------
    document.getElementById('saleForm').addEventListener('submit', function (event) {
        if (!customerId.value) {
            event.preventDefault();
            customerSearch.focus();
            openCustomerDropdown();
            alert('Please select a customer.');
            return;
        }

        const grand = parseFloat(document.getElementById('grandTotal').textContent) || 0;
        if (grand <= 0) {
            event.preventDefault();
            alert('Please add at least one product with a valid amount.');
            return;
        }

        for (const row of body.querySelectorAll('.item-row')) {
            const productInput = row.querySelector('.product-id');
            const quantityInput = row.querySelector('.qty');
            const quantity = parseFloat(quantityInput.value) || 0;
            const maxStock = parseFloat(quantityInput.max);

            if (!productInput.value) {
                event.preventDefault();
                alert('Please select a product in every product row.');
                row.querySelector('.product-search').focus();
                return;
            }

            if (quantity <= 0) {
                event.preventDefault();
                alert('Please enter a valid product quantity.');
                quantityInput.focus();
                return;
            }

            if (!Number.isNaN(maxStock) && quantity > maxStock) {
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

        const saveButton = document.getElementById('saveInvoiceButton');
        saveButton.disabled = true;
        saveButton.textContent = 'Saving...';
    });

    calculate();
});
</script>
@endpush
