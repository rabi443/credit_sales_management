<?php

namespace App\Http\Controllers;

use App\Models\DailyCashRecord;
use Illuminate\Http\Request;

class DailyCashRecordController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
            'from_date' => ['nullable', 'date'],
            'to_date' => [
                'nullable',
                'date',
                'after_or_equal:from_date',
            ],
            'per_page' => ['nullable', 'in:20,30,50,all'],
        ]);

        // Date used by the entry/edit form.
        $selectedDate = $validated['date'] ?? now()->toDateString();

        $fromDate = $validated['from_date'] ?? null;
        $toDate = $validated['to_date'] ?? null;

        // Records for the selected date, used by the entry form.
        $record = DailyCashRecord::whereDate(
            'record_date',
            $selectedDate
        )->first();

        // Build the history query.
        $filteredQuery = DailyCashRecord::query();

        if ($fromDate) {
            $filteredQuery->whereDate('record_date', '>=', $fromDate);
        }

        if ($toDate) {
            $filteredQuery->whereDate('record_date', '<=', $toDate);
        }

        // Calculate totals across ALL records in the selected date range.
        $totalRow = (clone $filteredQuery)
            ->selectRaw('
                COALESCE(SUM(sales), 0) as sales,
                COALESCE(SUM(saving), 0) as saving,
                COALESCE(SUM(purchase_use), 0) as purchase_use
            ')
            ->first();

        $totals = [
            'sales' => $totalRow->sales,
            'saving' => $totalRow->saving,
            'purchase_use' => $totalRow->purchase_use,
        ];

        // Records per page.
        $perPage = $validated['per_page'] ?? '20';

        // "All" displays every matching record on one page.
        $recordsPerPage = $perPage === 'all'
            ? max((clone $filteredQuery)->count(), 1)
            : (int) $perPage;

        $records = $filteredQuery
            ->orderByDesc('record_date')
            ->paginate($recordsPerPage)
            ->withQueryString();

        return view('credits.daily-records.index', compact(
            'selectedDate',
            'record',
            'records',
            'totals',
            'fromDate',
            'toDate',
            'perPage'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'record_date' => ['required', 'date'],
            'opening_balance' => ['required', 'numeric'],
            'closing_balance' => ['required', 'numeric'],
            'sales' => ['required', 'numeric'],
            'saving' => ['required', 'numeric'],
            'purchase_use' => ['required', 'numeric'],
        ]);

        DailyCashRecord::updateOrCreate(
            [
                'record_date' => $validated['record_date'],
            ],
            [
                'opening_balance' => $validated['opening_balance'],
                'closing_balance' => $validated['closing_balance'],
                'sales' => $validated['sales'],
                'saving' => $validated['saving'],
                'purchase_use' => $validated['purchase_use'],
            ]
        );

        return redirect()
            ->route('credits.daily-records.index', [
                'date' => $validated['record_date'],
            ])
            ->with('success', 'Daily cash record saved successfully.');
    }
}
