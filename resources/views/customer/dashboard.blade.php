@extends('layouts.customer')

@section('title', 'My Credit Dashboard')

@section('content')

<div class="space-y-6">

    {{-- ==========================================
         PAGE HEADER
    ========================================== --}}

    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Welcome, {{ $customer->name }} 👋
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Here you can track your purchases, payments and outstanding dues
            with Rabin Kirana Store.
        </p>
    </div>

    
    
    {{-- FEATURED PRODUCTS --}}
    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">

        {{-- HEADER --}}
        <div class="mb-4 flex items-center justify-between gap-3">

            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Discover Our Products 🛍️
                </h2>

                <p class="text-xs text-slate-500">
                    Popular products from Rabin Kirana Store.
                </p>
            </div>

            <a href="{{ route('customer.products.index') }}"
            class="shrink-0 text-sm font-semibold text-blue-600 hover:text-blue-800">
                View More →
            </a>

        </div>

        {{-- ONE ROW PRODUCTS --}}
        @if($featuredProducts->isNotEmpty())

            <div class="flex gap-3 overflow-x-auto pb-3">

                @foreach($featuredProducts as $product)

                    <div class="w-36 flex-none overflow-hidden rounded-lg border border-slate-200 bg-white transition hover:shadow-md sm:w-40">

                        {{-- IMAGE --}}
                        <a href="{{ route('customer.products.show', $product->id) }}"
                        class="block h-24 overflow-hidden bg-slate-100">

                            @if($product->image_path)

                                <img src="{{ asset('storage/' . $product->image_path) }}"
                                    alt="{{ $product->name }}"
                                    class="h-full w-full object-cover">

                            @else

                                <div class="flex h-full items-center justify-center text-3xl text-slate-300">
                                    📦
                                </div>

                            @endif

                        </a>

                        {{-- DETAILS --}}
                        <div class="p-2">

                            <a href="{{ route('customer.products.show', $product->id) }}"
                            class="block truncate text-xs font-bold text-slate-800 hover:text-blue-600"
                            title="{{ $product->name }}">
                                {{ $product->name }}
                            </a>

                            <p class="mt-1 text-sm font-bold text-blue-700">
                                Rs. {{ number_format($product->selling_price, 2) }}
                            </p>

                            <p class="text-xs text-green-600">
                                Stock: {{ $product->stock }}
                            </p>

                            {{-- ADD TO CART --}}
                            <form method="POST"
                                action="{{ route('customer.cart.add', $product->id) }}"
                                class="mt-2">

                                @csrf

                                <input type="hidden" name="quantity" value="1">

                                <button type="submit"
                                        class="w-full rounded-md bg-blue-600 px-2 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                    + Add to Cart
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <p class="py-6 text-center text-sm text-slate-500">
                No products available right now.
            </p>

        @endif

    </div>



    {{-- ==========================================
         SUMMARY CARDS
    ========================================== --}}

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        {{-- TOTAL TRANSACTIONS --}}

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Total Transaction Amount
                </p>

                <span class="rounded-lg bg-blue-50 p-2 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 14l2 2 4-4m5-5H4m16 0v11a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2z"/>
                    </svg>
                </span>

            </div>

            <h2 class="mt-3 text-2xl font-bold text-blue-700">
                Rs. {{ number_format($totalCredit, 2) }}
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Purchases in selected period
            </p>

        </div>


        {{-- TOTAL PAID --}}

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    Total Paid
                </p>

                <span class="rounded-lg bg-green-50 p-2 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </span>

            </div>

            <h2 class="mt-3 text-2xl font-bold text-green-700">
                Rs. {{ number_format($totalPaid, 2) }}
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Payments received in selected period
            </p>

        </div>


        {{-- ACTUAL ACCOUNT BALANCE --}}

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-slate-500">
                    {{ ($advance ?? 0) > 0 ? 'Net Advance' : 'Net Due' }}
                </p>

                <span class="rounded-lg p-2
                    {{ ($due ?? 0) > 0
                        ? 'bg-red-50 text-red-600'
                        : 'bg-green-50 text-green-600' }}">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m8-6a8 8 0 11-16 0 8 8 0 0116 0z"/>
                    </svg>

                </span>

            </div>

            <h2 class="mt-3 text-2xl font-bold
                {{ ($due ?? 0) > 0 ? 'text-red-600' : 'text-green-600' }}">

                Rs. {{ number_format(($advance ?? 0) > 0 ? $advance : ($due ?? 0), 2) }}

            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Based on outstanding invoices and unallocated payments
            </p>

        </div>

    </div>


    {{-- ==========================================
         DATE FILTER
    ========================================== --}}

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <div class="mb-4">

            <h2 class="text-lg font-bold text-slate-800">
                Filter Transactions
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Select dates to filter your transactions, payment history
                and outstanding invoices.
            </p>

        </div>


        <form method="GET"
              action="{{ route('customer.dashboard') }}"
              class="grid grid-cols-1 items-end gap-4 sm:grid-cols-3">

            {{-- FROM DATE --}}

            <div>

                <label for="from"
                       class="mb-1 block text-sm font-medium text-slate-700">

                    From Date

                </label>

                <input type="date"
                       name="from"
                       id="from"
                       value="{{ $from }}"
                       max="{{ $to ?: date('Y-m-d') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

            </div>


            {{-- TO DATE --}}

            <div>

                <label for="to"
                       class="mb-1 block text-sm font-medium text-slate-700">

                    To Date

                </label>

                <input type="date"
                       name="to"
                       id="to"
                       value="{{ $to }}"
                       min="{{ $from }}"
                       max="{{ date('Y-m-d') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

            </div>


            {{-- BUTTONS --}}

            <div class="flex gap-2">

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                    Apply Filter

                </button>

                <a href="{{ route('customer.dashboard') }}"
                   class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">

                    Clear

                </a>

            </div>

        </form>


        {{-- FILTER STATUS --}}

        <div class="mt-4 rounded-lg bg-blue-50 px-4 py-3 text-xs text-blue-700">

            @if($from || $to)

                <strong>Selected period:</strong>

                {{ $from ? \Carbon\Carbon::parse($from)->format('d M Y') : 'Beginning' }}

                to

                {{ $to ? \Carbon\Carbon::parse($to)->format('d M Y') : 'Today' }}

            @else

                Showing all transactions and payments.

            @endif

            <p class="mt-1">
                Outstanding invoices are filtered by invoice date.
                Paid amounts include all payments allocated to those invoices,
                matching the customer account calculation.
            </p>

        </div>

    </div>


    {{-- ==========================================
         1. MY TRANSACTIONS
    ========================================== --}}

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER --}}

        <div class="flex flex-col justify-between gap-2 border-b px-5 py-4 sm:flex-row sm:items-center">

            <div>

                <h2 class="text-lg font-bold text-slate-800">
                    My Transactions
                </h2>

                <p class="text-sm text-slate-500">
                    All credit purchase invoices.
                </p>

            </div>

            <div class="text-xs text-slate-500">
                {{ $sales->total() }} invoices found
            </div>

        </div>


        {{-- TABLE --}}

        <div class="max-h-80 overflow-x-auto overflow-y-auto">

            <table class="w-full min-w-[600px] text-left text-sm">

                <thead class="sticky top-0 z-10 bg-slate-50 text-slate-600 shadow-sm">

                    <tr>

                        <th class="px-5 py-3 font-semibold">
                            Invoice
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Date
                        </th>

                        <th class="px-5 py-3 text-right font-semibold">
                            Amount
                        </th>

                        <th class="px-5 py-3 text-center font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($sales as $sale)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $sale->invoice_no ?? ('#' . $sale->id) }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-slate-800">
                                Rs. {{ number_format($sale->total_amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('customer.invoices.show', $sale) }}"
                                   class="inline-flex items-center gap-1 font-semibold text-blue-600 hover:text-blue-800 hover:underline">

                                    View Invoice →

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="px-5 py-10 text-center text-slate-500">

                                <div class="mb-2 text-3xl">
                                    📄
                                </div>

                                <p class="font-medium">
                                    No credit purchases found.
                                </p>

                                <p class="mt-1 text-xs">
                                    Your credit invoices will appear here.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>


                {{-- TOTAL FOOTER --}}

                <tfoot class="sticky bottom-0 z-10 border-t-2 border-blue-200 bg-blue-50">

                    <tr>

                        <td colspan="2"
                            class="px-5 py-4 text-right font-bold text-slate-700">

                            Total Transaction Amount

                        </td>

                        <td class="whitespace-nowrap px-5 py-4 text-right text-base font-bold text-blue-700">

                            Rs. {{ number_format($totalCredit, 2) }}

                        </td>

                        <td></td>

                    </tr>

                </tfoot>

            </table>

        </div>


        {{-- PAGINATION --}}

        <div class="border-t border-slate-200 px-5 py-3">

            {{ $sales->links() }}

        </div>

    </div>



    {{-- ==========================================
         2. PAYMENT HISTORY
    ========================================== --}}

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        {{-- HEADER --}}

        <div class="flex flex-col justify-between gap-2 border-b px-5 py-4 sm:flex-row sm:items-center">

            <div>

                <h2 class="text-lg font-bold text-slate-800">
                    Payment History
                </h2>

                <p class="text-sm text-slate-500">
                    Payments recorded by the shop.
                </p>

            </div>

            <div class="text-xs text-slate-500">
                {{ $payments->total() }} payments found
            </div>

        </div>


        {{-- TABLE --}}

        <div class="max-h-80 overflow-x-auto overflow-y-auto">

            <table class="w-full min-w-[750px] text-left text-sm">

                <thead class="sticky top-0 z-10 bg-slate-50 text-slate-600 shadow-sm">

                    <tr>

                        <th class="px-5 py-3 font-semibold">
                            Payment ID
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Date
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Payment Method
                        </th>

                        <th class="px-5 py-3 text-right font-semibold">
                            Amount Paid
                        </th>

                        <th class="px-5 py-3 text-center font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($payments as $payment)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 font-medium text-slate-800">
                                #{{ $payment->id }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                            </td>

                            <td class="px-5 py-4 capitalize text-slate-700">
                                {{ $payment->payment_method ?? 'Cash' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-green-700">
                                Rs. {{ number_format($payment->amount, 2) }}
                            </td>

                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('customer.payments.show', $payment->id) }}"
                                   class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">

                                    View Details →

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="px-5 py-10 text-center text-slate-500">

                                <div class="mb-2 text-3xl">
                                    💰
                                </div>

                                <p class="font-medium">
                                    No payments found.
                                </p>

                                <p class="mt-1 text-xs">
                                    Your payment history will appear here.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>


                {{-- PAYMENT TOTAL FOOTER --}}

                <tfoot class="sticky bottom-0 z-10 border-t-2 border-green-200 bg-green-50">

                    <tr>

                        <td colspan="3"
                            class="px-5 py-4 text-right font-bold text-slate-700">

                            Total Payments

                        </td>

                        <td class="whitespace-nowrap px-5 py-4 text-right text-base font-bold text-green-700">

                            Rs. {{ number_format($totalPaid, 2) }}

                        </td>

                        <td></td>

                    </tr>

                </tfoot>

            </table>

        </div>


        {{-- PAGINATION --}}

        <div class="border-t border-slate-200 px-5 py-3">

            {{ $payments->links() }}

        </div>

    </div>



    {{-- ==========================================
         3. OUTSTANDING DUE TRANSACTIONS
    ========================================== --}}

    <div class="overflow-hidden rounded-xl border border-red-200 bg-white shadow-sm">

        {{-- HEADER --}}

        <div class="flex flex-col justify-between gap-2 border-b border-red-100 px-5 py-4 sm:flex-row sm:items-center">

            <div>

                <h2 class="text-lg font-bold text-slate-800">
                    Outstanding Due Transactions
                </h2>

                <p class="text-sm text-slate-500">
                    Only invoices with unpaid or partially paid balances.
                </p>

            </div>

            <div class="text-xs font-semibold text-red-600">
                {{ $outstandingSales->total() }} outstanding invoices
            </div>

        </div>


        {{-- TABLE --}}

        <div class="max-h-80 overflow-x-auto overflow-y-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="sticky top-0 z-10 bg-red-50 text-slate-600 shadow-sm">

                    <tr>

                        <th class="px-5 py-3 font-semibold">
                            Invoice
                        </th>

                        <th class="px-5 py-3 font-semibold">
                            Date
                        </th>

                        <th class="px-5 py-3 text-right font-semibold">
                            Total Amount
                        </th>

                        <th class="px-5 py-3 text-right font-semibold">
                            Paid Amount
                        </th>

                        <th class="px-5 py-3 text-right font-semibold">
                            Remaining Due
                        </th>

                        <th class="px-5 py-3 text-center font-semibold">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($outstandingSales as $sale)

                        {{-- Values are calculated in CustomerPortalController --}}
                        @php
                            $paidAmount = (float) ($sale->paid_amount_as_of ?? 0);
                            $dueAmount = (float) ($sale->remaining_due_as_of ?? 0);
                        @endphp

                        <tr class="transition hover:bg-red-50/40">

                            {{-- INVOICE --}}

                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ $sale->invoice_no ?? ('#' . $sale->id) }}
                            </td>


                            {{-- DATE --}}

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                            </td>


                            {{-- TOTAL AMOUNT --}}

                            <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-slate-700">
                                Rs. {{ number_format($sale->total_amount, 2) }}
                            </td>


                            {{-- PAID AMOUNT --}}

                            <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-green-700">
                                Rs. {{ number_format($paidAmount, 2) }}
                            </td>


                            {{-- REMAINING DUE --}}

                            <td class="whitespace-nowrap px-5 py-4 text-right font-bold text-red-600">
                                Rs. {{ number_format($dueAmount, 2) }}
                            </td>


                            {{-- ACTION --}}

                            <td class="px-5 py-4 text-center">

                                <a href="{{ route('customer.invoices.show', $sale) }}"
                                   class="inline-flex items-center gap-1 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">

                                    View Invoice →

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="px-5 py-10 text-center">

                                <div class="mb-2 text-3xl">
                                    ✅
                                </div>

                                <p class="font-semibold text-green-700">
                                    No Outstanding Due!
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    All invoices in the selected period are fully paid.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>


                {{-- OUTSTANDING TOTAL FOOTER --}}

                <tfoot class="sticky bottom-0 z-10 border-t-2 border-red-200 bg-red-50">

                    <tr>

                        <td colspan="4"
                            class="px-5 py-4 text-right font-bold text-slate-700">

                            Total Outstanding Due

                        </td>

                        <td class="whitespace-nowrap px-5 py-4 text-right text-base font-bold text-red-700">

                            Rs. {{ number_format($totalOutstandingDue, 2) }}

                        </td>

                        <td></td>

                    </tr>

                </tfoot>

            </table>

        </div>


        {{-- PAGINATION --}}

        <div class="border-t border-slate-200 px-5 py-3">

            {{ $outstandingSales->links() }}

        </div>

    </div>



    {{-- ==========================================
         ACCOUNT SUMMARY
    ========================================== --}}

    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        <h2 class="mb-4 text-lg font-bold text-slate-800">
            Account Summary
        </h2>

        <div class="space-y-3">

            {{-- TOTAL TRANSACTIONS --}}

            <div class="flex justify-between gap-3 text-sm">

                <span class="text-slate-600">
                    Total Transactions
                </span>

                <span class="font-semibold text-blue-700">
                    Rs. {{ number_format($totalCredit, 2) }}
                </span>

            </div>


            {{-- TOTAL PAID --}}

            <div class="flex justify-between gap-3 text-sm">

                <span class="text-slate-600">
                    Total Paid
                </span>

                <span class="font-semibold text-green-700">
                    Rs. {{ number_format($totalPaid, 2) }}
                </span>

            </div>


            {{-- NET BALANCE --}}

            <div class="border-t border-dashed border-slate-300 pt-3">

                <div class="flex justify-between gap-3">

                    <span class="font-bold text-slate-800">
                        {{ ($advance ?? 0) > 0 ? 'Net Advance' : 'Net Due' }}
                    </span>

                    <span class="text-lg font-bold
                        {{ ($due ?? 0) > 0 ? 'text-red-600' : 'text-green-600' }}">

                        Rs. {{ number_format(($advance ?? 0) > 0 ? $advance : ($due ?? 0), 2) }}

                    </span>

                </div>

            </div>


            {{-- ACTUAL OUTSTANDING --}}

            <div class="border-t border-dashed border-slate-300 pt-3">

                <div class="flex justify-between gap-3">

                    <span class="font-bold text-slate-800">
                        Actual Outstanding Invoice Due
                    </span>

                    <span class="text-lg font-bold text-red-600">
                        Rs. {{ number_format($totalOutstandingDue, 2) }}
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
