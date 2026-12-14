@extends('layouts.credit')

@section('title', 'Payment Details')

@section('content')

@php
    $allocated = (float) $payment->allocations->sum('amount');
    $unallocated = max(0, (float) $payment->amount - $allocated);
@endphp

<div class="mx-auto max-w-4xl">

    {{-- TOP ACTIONS --}}
    <div class="mb-5 flex justify-between print:hidden">

        <a href="{{ route('credits.customers.show', $payment->customer_id) }}"
           class="text-sm font-medium text-blue-600 hover:underline">
            ← Back to Customer
        </a>

        <button onclick="window.print()"
                class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">
            Print Receipt
        </button>

    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

        {{-- HEADER --}}
        <div class="mb-7 flex justify-between border-b border-slate-200 pb-5">

            <div>
                <h1 class="text-2xl font-bold text-slate-900">
                    Rabin Kirana Store
                </h1>

                <p class="mt-1 text-sm text-slate-500">
                    Payment Receipt
                </p>
            </div>

            <div class="text-right">
                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                    Received
                </span>

                <p class="mt-2 font-bold text-slate-800">
                    {{ $payment->receipt_no ?? '#'.$payment->id }}
                </p>
            </div>

        </div>

        {{-- CUSTOMER --}}
        <div class="mb-7 grid grid-cols-2 gap-4">

            <div>
                <p class="text-xs uppercase text-slate-500">
                    Customer
                </p>

                <h2 class="mt-1 font-bold text-slate-900">
                    {{ $payment->customer->name ?? 'N/A' }}
                </h2>

                <p class="text-sm text-slate-500">
                    {{ $payment->customer->phone ?? '' }}
                </p>
            </div>

            <div class="text-right">
                <p class="text-xs uppercase text-slate-500">
                    Payment Date
                </p>

                <p class="mt-1 font-semibold text-slate-800">
                    {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Method: {{ $payment->payment_method ?? 'Cash' }}
                </p>
            </div>

        </div>

        {{-- PAYMENT AMOUNT --}}
        <div class="mb-7 rounded-xl border border-green-200 bg-green-50 p-5">

            <p class="text-sm text-green-700">
                Amount Received
            </p>

            <h2 class="mt-1 text-3xl font-bold text-green-700">
                Rs. {{ number_format($payment->amount, 2) }}
            </h2>

        </div>

        {{-- ALLOCATED INVOICES --}}
        <h2 class="mb-4 text-lg font-bold text-slate-800">
            Allocated Transactions
        </h2>

        @forelse($payment->allocations as $allocation)

            @php
                $sale = $allocation->sale;

                $invoiceTotal = (float) ($sale?->total_amount ?? 0);

                $invoicePaid = (float) (
                    $sale?->allocations?->sum('amount') ?? 0
                );

                $invoiceDue = max(0, $invoiceTotal - $invoicePaid);
            @endphp

            <div class="mb-5 overflow-hidden rounded-xl border border-slate-200">

                {{-- INVOICE HEADER --}}
                <div class="flex justify-between gap-3 bg-slate-50 p-4">

                    <div>
                        <p class="font-bold text-slate-800">
                            {{ $sale?->invoice_no ?? 'Invoice not found' }}
                        </p>

                        @if($sale)
                            <p class="text-xs text-slate-500">
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                            </p>
                        @endif
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-slate-500">
                            This Payment
                        </p>

                        <p class="font-bold text-green-600">
                            Rs. {{ number_format($allocation->amount, 2) }}
                        </p>
                    </div>

                </div>

                @if($sale)

                    {{-- PRODUCTS --}}
                    <div class="overflow-x-auto">

                        <table class="w-full min-w-[550px] text-left text-sm">

                            <thead class="border-b bg-white text-slate-500">

                                <tr>
                                    <th class="px-4 py-3">Image</th>
                                    <th class="px-4 py-3">Product</th>
                                    <th class="px-4 py-3">Quantity</th>
                                    <th class="px-4 py-3">Rate</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                </tr>

                            </thead>

                            <tbody class="divide-y divide-slate-100">

                                @forelse($sale->items as $item)

                                    <tr>

                                        {{-- CLICKABLE PRODUCT IMAGE --}}
                                        <td class="px-4 py-3">

                                            @if($item->product && $item->product->image_path)

                                                @php
                                                    $productImage = \Illuminate\Support\Facades\Storage::url(
                                                        $item->product->image_path
                                                    );
                                                @endphp

                                                <a href="{{ $productImage }}"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   title="Click to view full product image"
                                                   class="inline-block">

                                                    <img
                                                        src="{{ $productImage }}"
                                                        alt="{{ $item->product_name }}"
                                                        loading="lazy"
                                                        class="h-14 w-14 cursor-pointer rounded-lg border border-slate-200 object-cover shadow-sm transition duration-200 hover:scale-110 hover:shadow-md"
                                                    >

                                                </a>

                                            @else

                                                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-slate-100 text-2xl">
                                                    📦
                                                </div>

                                            @endif

                                        </td>

                                        {{-- PRODUCT NAME --}}
                                        <td class="px-4 py-3 font-medium text-slate-800">
                                            {{ $item->product_name }}
                                        </td>

                                        {{-- QUANTITY --}}
                                        <td class="px-4 py-3 text-slate-600">
                                            {{ $item->quantity }} {{ $item->unit }}
                                        </td>

                                        {{-- RATE --}}
                                        <td class="px-4 py-3 text-slate-600">
                                            Rs. {{ number_format($item->unit_price, 2) }}
                                        </td>

                                        {{-- TOTAL --}}
                                        <td class="px-4 py-3 text-right font-semibold text-slate-800">
                                            Rs. {{ number_format(
                                                $item->total ?? ($item->quantity * $item->unit_price),
                                                2
                                            ) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5"
                                            class="px-4 py-5 text-center text-slate-500">
                                            No products found for this invoice.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- INVOICE SUMMARY --}}
                    <div class="space-y-2 border-t border-slate-200 bg-slate-50 p-4 text-sm">

                        <div class="flex justify-between">
                            <span class="text-slate-600">Invoice Total</span>

                            <strong>
                                Rs. {{ number_format($invoiceTotal, 2) }}
                            </strong>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-600">Total Paid</span>

                            <strong class="text-green-600">
                                Rs. {{ number_format($invoicePaid, 2) }}
                            </strong>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-slate-600">Remaining Due</span>

                            <strong class="{{ $invoiceDue > 0 ? 'text-red-600' : 'text-green-600' }}">
                                Rs. {{ number_format($invoiceDue, 2) }}
                            </strong>
                        </div>

                        <div class="pt-2 text-right">

                            <a href="{{ route('credits.sales.show', $sale->id) }}"
                               class="font-semibold text-blue-600 hover:underline">
                                View Invoice →
                            </a>

                        </div>

                    </div>

                @else

                    <div class="p-5 text-sm text-red-600">
                        The invoice associated with this payment could not be found.
                    </div>

                @endif

            </div>

        @empty

            <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                No invoice allocations found for this payment.
            </div>

        @endforelse

        {{-- PAYMENT SUMMARY --}}
        <div class="mt-7 space-y-3 border-t border-slate-200 pt-5">

            <div class="flex justify-between">
                <span class="text-slate-600">Total Received</span>

                <strong>
                    Rs. {{ number_format($payment->amount, 2) }}
                </strong>
            </div>

            <div class="flex justify-between">
                <span class="text-slate-600">Allocated Amount</span>

                <strong class="text-green-600">
                    Rs. {{ number_format($allocated, 2) }}
                </strong>
            </div>

            <div class="flex justify-between border-t border-slate-200 pt-3">
                <strong class="text-slate-800">Unallocated / Advance</strong>

                <strong class="text-blue-600">
                    Rs. {{ number_format($unallocated, 2) }}
                </strong>
            </div>

        </div>

        {{-- NOTES --}}
        @if($payment->reference || $payment->notes)

            <div class="mt-6 rounded-lg bg-slate-50 p-4">

                @if($payment->reference)
                    <p class="text-sm">
                        <strong>Reference:</strong>
                        {{ $payment->reference }}
                    </p>
                @endif

                @if($payment->notes)
                    <p class="mt-2 text-sm">
                        <strong>Notes:</strong>
                        {{ $payment->notes }}
                    </p>
                @endif

            </div>

        @endif

        {{-- FOOTER --}}
        <div class="mt-8 border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
            Thank you for your payment. Generated by Rabin Credit Manager.
        </div>

    </div>

</div>

{{-- PRINT CSS --}}
<style>
    @media print {

        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            background: white !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        button,
        a,
        nav,
        header,
        footer {
            display: none !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .rounded-xl {
            break-inside: avoid;
        }

        table {
            width: 100% !important;
        }
    }
</style>

@endsection
