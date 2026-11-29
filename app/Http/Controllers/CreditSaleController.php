<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CreditSale;
use App\Models\CreditSaleItem;
use App\Models\CreditPayment;
use App\Models\CreditPaymentAllocation;
use App\Models\Product;
use App\Models\TemporarySale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreditSaleController extends Controller
{
    /**
     * Show the new credit sale form.
     */
    public function create()
    {
        $customers = Customer::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('credits.sales.create', compact(
            'customers',
            'products'
        ));
    }

    /**
     * Display sale details.
     */
    public function show($id)
    {
        $sale = CreditSale::with([
            'customer',
            'items',
            'allocations',
        ])->findOrFail($id);

        return view('credits.sales.show', compact('sale'));
    }

    /**
     * Store sale and optionally record payment.
     * Supports confirming a temporary sale.
     * Deducts product stock after successful invoice creation.
     */
    public function store(Request $request)
    {
        // ==========================================
        // VALIDATION
        // ==========================================

        $data = $request->validate([

            'customer_id' => [
                'required',
                'exists:customers,id',
            ],

            'sale_date' => [
                'required',
                'date',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'temporary_sale_id' => [
                'nullable',
                'exists:temporary_sales,id',
            ],

            // Products
            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'numeric',
                'gt:0',
                'max:99999999',
            ],

            'items.*.unit_price' => [
                'required',
                'numeric',
                'gte:0',
                'max:999999999',
            ],

            // Payment
            'payment_type' => [
                'required',
                'in:cash,online,credit,partial',
            ],

            'amount_received' => [
                'nullable',
                'numeric',
                'gte:0',
            ],

            'payment_method' => [
                'nullable',
                'in:cash,esewa,khalti,bank,other',
            ],

            'payment_reference' => [
                'nullable',
                'string',
                'max:100',
            ],

            'payment_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        // ==========================================
        // VERIFY TEMPORARY BILL
        // ==========================================

        if (!empty($data['temporary_sale_id'])) {

            $temporarySale = TemporarySale::with('items')
                ->findOrFail($data['temporary_sale_id']);

            if (
                (int) $temporarySale->customer_id !==
                (int) $data['customer_id']
            ) {
                throw ValidationException::withMessages([
                    'customer_id' =>
                        'The selected customer does not match the temporary bill.',
                ]);
            }

            if ($temporarySale->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' =>
                        'The temporary bill does not contain any products.',
                ]);
            }
        }

        // ==========================================
        // CALCULATE INVOICE TOTAL
        // ==========================================

        $total = collect($data['items'])->sum(
            fn ($item) => round(
                (float) $item['quantity'] *
                (float) $item['unit_price'],
                2
            )
        );

        $total = round($total, 2);

        if ($total <= 0) {
            throw ValidationException::withMessages([
                'items' => 'Invoice total must be greater than zero.',
            ]);
        }

        // ==========================================
        // DETERMINE PAYMENT
        // ==========================================

        $paymentType = $data['payment_type'];

        $amountReceived = 0;
        $paymentMethod = null;

        // FULL CASH PAYMENT
        if ($paymentType === 'cash') {

            $amountReceived = $total;
            $paymentMethod = 'cash';
        }

        // FULL ONLINE PAYMENT
        if ($paymentType === 'online') {

            if (
                empty($data['payment_method']) ||
                !in_array($data['payment_method'], [
                    'esewa',
                    'khalti',
                    'bank',
                    'other',
                ])
            ) {
                throw ValidationException::withMessages([
                    'payment_method' =>
                        'Please select an online payment method.',
                ]);
            }

            $amountReceived = $total;
            $paymentMethod = $data['payment_method'];
        }

        // PARTIAL PAYMENT
        if ($paymentType === 'partial') {

            $amountReceived = round(
                (float) ($data['amount_received'] ?? 0),
                2
            );

            if ($amountReceived <= 0) {
                throw ValidationException::withMessages([
                    'amount_received' =>
                        'Please enter the amount received.',
                ]);
            }

            if ($amountReceived > $total) {
                throw ValidationException::withMessages([
                    'amount_received' =>
                        'Received amount cannot exceed the invoice total.',
                ]);
            }

            if (empty($data['payment_method'])) {
                throw ValidationException::withMessages([
                    'payment_method' =>
                        'Please select how the partial payment was received.',
                ]);
            }

            $paymentMethod = $data['payment_method'];
        }

        // CREDIT PAYMENT
        if ($paymentType === 'credit') {

            $amountReceived = 0;
            $paymentMethod = null;
        }

        // ==========================================
        // SAVE INVOICE, PAYMENT AND UPDATE STOCK
        // ==========================================

        $sale = DB::transaction(function () use (
            $data,
            $total,
            $amountReceived,
            $paymentMethod
        ) {

            // ======================================
            // LOCK CUSTOMER
            // ======================================

            $customer = Customer::whereKey($data['customer_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // ======================================
            // VERIFY AND LOCK TEMPORARY BILL
            // ======================================

            $temporarySale = null;

            if (!empty($data['temporary_sale_id'])) {

                $temporarySale = TemporarySale::whereKey(
                    $data['temporary_sale_id']
                )
                    ->where('customer_id', $customer->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $temporaryItems = $temporarySale->items()
                    ->orderBy('id')
                    ->get();

                if ($temporaryItems->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => 'This temporary bill has no products.',
                    ]);
                }
            }

            // ======================================
            // GET AND LOCK SELECTED PRODUCTS
            // ======================================

            $productIds = collect($data['items'])
                ->pluck('product_id')
                ->unique()
                ->values();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Check whether all products still exist.
            if ($products->count() !== $productIds->count()) {

                throw ValidationException::withMessages([
                    'items' =>
                        'One or more selected products no longer exist.',
                ]);
            }

            // ======================================
            // CALCULATE REQUIRED QUANTITY PER PRODUCT
            // ======================================

            $requestedQuantities = collect($data['items'])
                ->groupBy('product_id')
                ->map(function ($items) {

                    return round(
                        $items->sum(
                            fn ($item) => (float) $item['quantity']
                        ),
                        2
                    );
                });

            // ======================================
            // CHECK AVAILABLE STOCK
            // ======================================

            foreach ($requestedQuantities as $productId => $requestedQty) {

                $product = $products->get($productId);

                if ((float) $product->stock < $requestedQty) {

                    throw ValidationException::withMessages([
                        'items' =>
                            "Insufficient stock for {$product->name}. " .
                            "Available: {$product->stock}, " .
                            "requested: {$requestedQty}.",
                    ]);
                }
            }

            // ======================================
            // CREATE PERMANENT INVOICE
            // ======================================

            $sale = CreditSale::create([

                'customer_id' => $customer->id,

                'invoice_no' => 'CR-' .
                    now()->format('Ymd') .
                    '-' .
                    strtoupper(Str::random(6)),

                'sale_date' => $data['sale_date'],

                'total_amount' => $total,

                'notes' => $data['notes'] ?? null,
            ]);

            // ======================================
            // SAVE INVOICE PRODUCTS
            // ======================================

            foreach ($data['items'] as $item) {

                $product = $products->get($item['product_id']);

                $qty = (float) $item['quantity'];
                $price = (float) $item['unit_price'];

                CreditSaleItem::create([

                    'credit_sale_id' => $sale->id,

                    'product_id' => $product->id,

                    'product_name' => $product->name,

                    'unit' => $product->unit,

                    'quantity' => $qty,

                    'unit_price' => $price,

                    'line_total' => round($qty * $price, 2),
                ]);
            }

            // ======================================
            // DEDUCT SOLD QUANTITY FROM STOCK
            // ======================================

            foreach ($requestedQuantities as $productId => $requestedQty) {

                $product = $products->get($productId);

                $product->stock = round(
                    (float) $product->stock -
                    (float) $requestedQty,
                    2
                );

                $product->save();
            }

            // ======================================
            // ALLOCATE EXISTING CUSTOMER ADVANCE
            // ======================================

            $this->allocateAvailablePayments($customer->id);

            // ======================================
            // RECORD NEW PAYMENT
            // ======================================

            if ($amountReceived > 0) {

                $payment = CreditPayment::create([

                    'customer_id' => $customer->id,

                    'receipt_no' => 'PAY-' .
                        now()->format('Ymd') .
                        '-' .
                        strtoupper(Str::random(6)),

                    'payment_date' => $data['sale_date'],

                    'amount' => $amountReceived,

                    'payment_method' => $paymentMethod,

                    'reference' => $data['payment_reference'] ?? null,

                    'notes' => $data['payment_notes'] ?? null,
                ]);

                // Calculate invoice amount already paid.
                $alreadyPaid = (float) CreditPaymentAllocation::where(
                    'credit_sale_id',
                    $sale->id
                )->sum('amount');

                $due = max(
                    0,
                    round(
                        (float) $sale->total_amount - $alreadyPaid,
                        2
                    )
                );

                $allocate = min($amountReceived, $due);

                // Allocate new payment to this invoice.
                if ($allocate > 0) {

                    CreditPaymentAllocation::create([

                        'credit_payment_id' => $payment->id,

                        'credit_sale_id' => $sale->id,

                        'amount' => $allocate,
                    ]);
                }
            }

            // ======================================
            // DELETE TEMPORARY BILL
            // ======================================

            if ($temporarySale) {
                $temporarySale->delete();
            }

            return $sale;
        });

        // ==========================================
        // SUCCESS MESSAGE
        // ==========================================

        $message = $amountReceived >= $total
            ? 'Invoice saved and fully paid.'
            : (
                $amountReceived > 0
                    ? 'Invoice saved with partial payment.'
                    : 'Credit invoice saved. No payment received.'
            );

        $message .= ' Product stock has been updated.';

        if (!empty($data['temporary_sale_id'])) {
            $message .= ' Temporary bill has been cleared.';
        }

        return redirect()
            ->route('credits.customers.show', $sale->customer_id)
            ->with('success', $message);
    }

    /**
     * Allocate available customer payments to oldest unpaid invoices.
     */
    private function allocateAvailablePayments(int $customerId): void
    {
        $payments = CreditPayment::where('customer_id', $customerId)
            ->orderBy('payment_date')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $sales = CreditSale::where('customer_id', $customerId)
            ->orderBy('sale_date')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($payments as $payment) {

            $alreadyAllocated = (float) CreditPaymentAllocation::where(
                'credit_payment_id',
                $payment->id
            )->sum('amount');

            $available = round(
                (float) $payment->amount - $alreadyAllocated,
                2
            );

            if ($available <= 0) {
                continue;
            }

            foreach ($sales as $sale) {

                $alreadyPaid = (float) CreditPaymentAllocation::where(
                    'credit_sale_id',
                    $sale->id
                )->sum('amount');

                $due = round(
                    (float) $sale->total_amount - $alreadyPaid,
                    2
                );

                if ($due <= 0) {
                    continue;
                }

                $allocate = min($available, $due);

                if ($allocate <= 0) {
                    continue;
                }

                CreditPaymentAllocation::create([

                    'credit_payment_id' => $payment->id,

                    'credit_sale_id' => $sale->id,

                    'amount' => $allocate,
                ]);

                $available = round(
                    $available - $allocate,
                    2
                );

                if ($available <= 0) {
                    break;
                }
            }
        }
    }
}
