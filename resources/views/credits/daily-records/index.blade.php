@extends('layouts.credit')

@section('title', 'Daily Cash Records')

@section('content')

<div class="mx-auto max-w-7xl space-y-6 px-4 py-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Daily Cash Records</h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage daily balances, sales, saving and purchase use.
            </p>
        </div>

        <button type="button"
                onclick="openAddModal()"
                class="rounded-lg bg-blue-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-blue-700">
            + Add Daily Record
        </button>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
            <p class="text-sm font-medium text-blue-700">Total Sales</p>
            <h2 class="mt-2 text-2xl font-bold text-blue-800">
                Rs. {{ number_format((float) $totals['sales'], 2) }}
            </h2>
            <p class="mt-2 text-xs text-blue-600">For the selected date range</p>
        </div>

        <div class="rounded-xl border border-green-200 bg-green-50 p-5 shadow-sm">
            <p class="text-sm font-medium text-green-700">Total Saving</p>
            <h2 class="mt-2 text-2xl font-bold text-green-800">
                Rs. {{ number_format((float) $totals['saving'], 2) }}
            </h2>
            <p class="mt-2 text-xs text-green-600">For the selected date range</p>
        </div>

        <div class="rounded-xl border border-purple-200 bg-purple-50 p-5 shadow-sm">
            <p class="text-sm font-medium text-purple-700">Total Purchase Use</p>
            <h2 class="mt-2 text-2xl font-bold text-purple-800">
                Rs. {{ number_format((float) $totals['purchase_use'], 2) }}
            </h2>
            <p class="mt-2 text-xs text-purple-600">For the selected date range</p>
        </div>

    </div>

    {{-- HISTORY SECTION --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 px-5 py-4">
            <h2 class="text-lg font-semibold text-gray-800">Daily Record History</h2>
            <p class="mt-1 text-sm text-gray-500">
                Filter, view and edit your saved daily records.
            </p>
        </div>

        {{-- FILTERS --}}
        <form method="GET"
              action="{{ route('credits.daily-records.index') }}"
              class="border-b border-gray-200 bg-gray-50 p-5">

            <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-4">

                <div>
                    <label for="from_date" class="mb-2 block text-sm font-medium text-gray-700">
                        From Date
                    </label>
                    <input type="date"
                           name="from_date"
                           id="from_date"
                           value="{{ request('from_date') }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </div>

                <div>
                    <label for="to_date" class="mb-2 block text-sm font-medium text-gray-700">
                        To Date
                    </label>
                    <input type="date"
                           name="to_date"
                           id="to_date"
                           value="{{ request('to_date') }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                </div>

                <div>
                    <label for="per_page" class="mb-2 block text-sm font-medium text-gray-700">
                        Display Records
                    </label>
                    <select name="per_page"
                            id="per_page"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        <option value="20" {{ request('per_page', '20') == '20' ? 'selected' : '' }}>20 Records</option>
                        <option value="30" {{ request('per_page') == '30' ? 'selected' : '' }}>30 Records</option>
                        <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 Records</option>
                        <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>All Records</option>
                    </select>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Apply Filter
                    </button>

                    <a href="{{ route('credits.daily-records.index') }}"
                       class="w-full rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-100">
                        Clear
                    </a>
                </div>

            </div>

            @if(request('from_date') || request('to_date'))
                <p class="mt-3 text-xs text-gray-500">
                    Showing records
                    @if(request('from_date'))
                        from {{ \Carbon\Carbon::parse(request('from_date'))->format('d M Y') }}
                    @endif
                    @if(request('to_date'))
                        to {{ \Carbon\Carbon::parse(request('to_date'))->format('d M Y') }}
                    @endif
                </p>
            @endif

        </form>

        {{-- RECORD COUNT --}}
        <div class="flex flex-col justify-between gap-2 px-5 py-4 sm:flex-row sm:items-center">
            <p class="text-sm text-gray-600">
                Total Records:
                <span class="font-bold text-gray-800">{{ $records->total() }}</span>
            </p>

            <p class="text-sm text-gray-500">
                @if($records->total() > 0)
                    Showing {{ $records->firstItem() }} to {{ $records->lastItem() }}
                @else
                    No records to display
                @endif
            </p>
        </div>

        {{-- TABLE --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-600">Date</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Opening Balance</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Closing Balance</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Sales</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Saving</th>
                        <th class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-600">Purchase Use</th>
                        <th class="whitespace-nowrap px-4 py-3 text-center font-semibold text-gray-600">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse($records as $item)
                        <tr class="transition hover:bg-gray-50">

                            <td class="whitespace-nowrap px-4 py-3 font-medium text-gray-800">
                                {{ $item->record_date->format('d M Y') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right text-gray-700">
                                {{ number_format((float) $item->opening_balance, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right text-gray-700">
                                {{ number_format((float) $item->closing_balance, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-blue-700">
                                {{ number_format((float) $item->sales, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right font-medium text-green-700">
                                {{ number_format((float) $item->saving, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-right font-medium text-purple-700">
                                {{ number_format((float) $item->purchase_use, 2) }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-3 text-center">
                                <button type="button"
                                        onclick="openEditModal(this)"
                                        data-date="{{ $item->record_date->format('Y-m-d') }}"
                                        data-opening="{{ $item->opening_balance }}"
                                        data-closing="{{ $item->closing_balance }}"
                                        data-sales="{{ $item->sales }}"
                                        data-saving="{{ $item->saving }}"
                                        data-purchase="{{ $item->purchase_use }}"
                                        class="rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-200">
                                    Edit
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-3xl">📋</span>
                                    <p class="font-medium">No daily records found.</p>
                                    <p class="text-xs">Try changing the date range or add a new record.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

                {{-- TOTALS --}}
                <tfoot class="border-t-2 border-blue-200 bg-blue-50">
                    <tr class="font-bold text-gray-800">

                        <td colspan="3" class="whitespace-nowrap px-4 py-4 text-left">
                            TOTAL
                        </td>

                        <td class="whitespace-nowrap px-4 py-4 text-right text-blue-700">
                            {{ number_format((float) $totals['sales'], 2) }}
                        </td>

                        <td class="whitespace-nowrap px-4 py-4 text-right text-green-700">
                            {{ number_format((float) $totals['saving'], 2) }}
                        </td>

                        <td class="whitespace-nowrap px-4 py-4 text-right text-purple-700">
                            {{ number_format((float) $totals['purchase_use'], 2) }}
                        </td>

                        <td></td>
                    </tr>
                </tfoot>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-gray-200 px-4 py-4">
            {{ $records->links() }}
        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- ADD / EDIT MODAL --}}
{{-- ========================================================= --}}

<div id="dailyRecordModal"
     class="fixed inset-0 z-50 hidden items-center justify-center overflow-y-auto bg-black/50 px-4 py-6">

    <div class="my-auto w-full max-w-3xl overflow-hidden rounded-xl bg-white shadow-2xl">

        {{-- MODAL HEADER --}}
        <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-5 py-4">

            <div>
                <h2 id="modalTitle" class="text-xl font-bold text-gray-800">
                    Add Daily Record
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Enter the daily cash record details below.
                </p>
            </div>

            <button type="button"
                    onclick="closeDailyRecordModal()"
                    class="rounded-lg px-3 py-1 text-2xl text-gray-500 hover:bg-gray-200 hover:text-gray-800">
                &times;
            </button>

        </div>

        {{-- MODAL FORM --}}
        <form method="POST"
              action="{{ route('credits.daily-records.store') }}"
              class="space-y-5 p-5">

            @csrf

            {{-- DATE --}}
            <div>
                <label for="modal_record_date"
                       class="mb-2 block text-sm font-semibold text-gray-700">
                    Record Date *
                </label>

                <input type="date"
                       name="record_date"
                       id="modal_record_date"
                       value="{{ old('record_date', now()->toDateString()) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-3 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-xs">

                @error('record_date')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- AMOUNT FIELDS --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="modal_opening_balance"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Opening Balance
                    </label>

                    <input type="number"
                           step="any"
                           name="opening_balance"
                           id="modal_opening_balance"
                           value="{{ old('opening_balance', '0.00') }}"
                           required
                           placeholder="Enter opening balance"
                           class="w-full rounded-lg border border-gray-300 px-3 py-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('opening_balance')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="modal_closing_balance"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Closing Balance
                    </label>

                    <input type="number"
                           step="any"
                           name="closing_balance"
                           id="modal_closing_balance"
                           value="{{ old('closing_balance', '0.00') }}"
                           required
                           placeholder="Enter closing balance"
                           class="w-full rounded-lg border border-gray-300 px-3 py-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('closing_balance')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="modal_sales"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Sales
                    </label>

                    <input type="number"
                           step="any"
                           name="sales"
                           id="modal_sales"
                           value="{{ old('sales', '0.00') }}"
                           required
                           placeholder="Enter daily sales amount"
                           class="w-full rounded-lg border border-gray-300 px-3 py-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('sales')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="modal_saving"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Saving
                    </label>

                    <input type="number"
                           step="any"
                           name="saving"
                           id="modal_saving"
                           value="{{ old('saving', '0.00') }}"
                           required
                           placeholder="Enter saving amount"
                           class="w-full rounded-lg border border-gray-300 px-3 py-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('saving')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="modal_purchase_use"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Purchase Use
                    </label>

                    <input type="number"
                           step="any"
                           name="purchase_use"
                           id="modal_purchase_use"
                           value="{{ old('purchase_use', '0.00') }}"
                           required
                           placeholder="Enter purchase use amount"
                           class="w-full rounded-lg border border-gray-300 px-3 py-3 text-lg font-semibold focus:border-blue-500 focus:ring-2 focus:ring-blue-200">

                    @error('purchase_use')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- INFORMATION --}}
            <div class="rounded-lg border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                <p class="font-semibold">Important Information</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                    <li>All five fields accept positive and negative amounts.</li>
                    <li>Use a minus sign (-) before an amount for negative values.</li>
                    <li>Only one record can be saved for each date.</li>
                    <li>Saving an existing date updates that date's record.</li>
                </ul>
            </div>

            {{-- MODAL BUTTONS --}}
            <div class="flex flex-col justify-end gap-3 border-t border-gray-200 pt-4 sm:flex-row">

                <button type="button"
                        onclick="closeDailyRecordModal()"
                        class="rounded-lg border border-gray-300 px-6 py-3 font-semibold text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>

                <button type="submit"
                        id="modalSubmitButton"
                        class="rounded-lg bg-green-600 px-6 py-3 font-semibold text-white hover:bg-green-700">
                    Save Record
                </button>

            </div>

        </form>

    </div>

</div>


{{-- ========================================================= --}}
{{-- MODAL JAVASCRIPT --}}
{{-- ========================================================= --}}

<script>
    const dailyRecordModal = document.getElementById('dailyRecordModal');

    function openAddModal() {
        document.getElementById('modalTitle').textContent = 'Add Daily Record';
        document.getElementById('modalSubmitButton').textContent = 'Save Record';

        document.getElementById('modal_record_date').value =
            new Date().toLocaleDateString('en-CA');

        document.getElementById('modal_opening_balance').value = '0.00';
        document.getElementById('modal_closing_balance').value = '0.00';
        document.getElementById('modal_sales').value = '0.00';
        document.getElementById('modal_saving').value = '0.00';
        document.getElementById('modal_purchase_use').value = '0.00';

        dailyRecordModal.classList.remove('hidden');
        dailyRecordModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function openEditModal(button) {
        document.getElementById('modalTitle').textContent = 'Edit Daily Record';
        document.getElementById('modalSubmitButton').textContent = 'Update Record';

        document.getElementById('modal_record_date').value = button.dataset.date;
        document.getElementById('modal_opening_balance').value = button.dataset.opening;
        document.getElementById('modal_closing_balance').value = button.dataset.closing;
        document.getElementById('modal_sales').value = button.dataset.sales;
        document.getElementById('modal_saving').value = button.dataset.saving;
        document.getElementById('modal_purchase_use').value = button.dataset.purchase;

        dailyRecordModal.classList.remove('hidden');
        dailyRecordModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeDailyRecordModal() {
        dailyRecordModal.classList.add('hidden');
        dailyRecordModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    // Close modal when clicking outside the modal content.
    dailyRecordModal.addEventListener('click', function(event) {
        if (event.target === dailyRecordModal) {
            closeDailyRecordModal();
        }
    });

    // Close modal with Escape key.
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !dailyRecordModal.classList.contains('hidden')) {
            closeDailyRecordModal();
        }
    });

    // Reopen modal after validation errors and preserve submitted values.
    @if($errors->any())
        document.getElementById('modalTitle').textContent = 'Add / Edit Daily Record';
        document.getElementById('modalSubmitButton').textContent = 'Save Record';

        dailyRecordModal.classList.remove('hidden');
        dailyRecordModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    @endif
</script>

@endsection
