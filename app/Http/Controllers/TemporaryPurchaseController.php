<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseImage;
use App\Models\PurchaseItem;
use App\Models\TemporaryPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TemporaryPurchaseController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('name')->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $temporaryPurchases = TemporaryPurchase::with([
            'items.category',
            'images',
        ])->latest()->get();

        $purchaseItems = [];

        return view('credits.purchases.create', compact(
            'products',
            'categories',
            'temporaryPurchases',
            'purchaseItems'
        ));
    }

    public function startDraft(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => ['required', 'string', 'max:255'],
            'invoice_no' => ['nullable', 'string', 'max:255'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $purchase = DB::transaction(function () use ($validated) {
            $sequence = DB::table('purchase_sequences')
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                DB::table('purchase_sequences')->insert([
                    'last_number' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $purchaseNumber = 1;
            } else {
                $purchaseNumber = $sequence->last_number + 1;

                DB::table('purchase_sequences')
                    ->where('id', $sequence->id)
                    ->update([
                        'last_number' => $purchaseNumber,
                        'updated_at' => now(),
                    ]);
            }

            return TemporaryPurchase::create([
                'purchase_number' => $purchaseNumber,
                'supplier_name' => $validated['supplier_name'],
                'invoice_no' => $validated['invoice_no'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'notes' => $validated['notes'] ?? null,
                'total_amount' => 0,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Temporary purchase bill created successfully.',
            'purchase' => [
                'id' => $purchase->id,
                'purchase_number' => $purchase->purchase_number,
                'supplier_name' => $purchase->supplier_name,
                'purchase_date' => $purchase->purchase_date->format('Y-m-d'),
                'total_amount' => (float) $purchase->total_amount,
            ],
        ]);
    }

    public function addItem(Request $request, $purchaseId)
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'exists:products,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'in:pcs,carton,box,pack,jar,set,mala,poka'],
            'pieces_per_pack' => ['required', 'numeric', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'gte:0'],
        ]);

        $purchase = TemporaryPurchase::findOrFail($purchaseId);

        $product = !empty($validated['product_id'])
            ? Product::findOrFail($validated['product_id'])
            : null;

        $productName = $product
            ? $product->name
            : $validated['product_name'];

        $quantity = (float) $validated['quantity'];
        $piecesPerPack = $validated['unit'] === 'pcs'
            ? 1
            : (float) $validated['pieces_per_pack'];

        $unitPrice = (float) $validated['unit_price'];
        $stockQuantity = $quantity * $piecesPerPack;
        $totalPrice = $quantity * $unitPrice;

        $item = DB::transaction(function () use (
            $purchase,
            $product,
            $productName,
            $validated,
            $quantity,
            $piecesPerPack,
            $stockQuantity,
            $unitPrice,
            $totalPrice
        ) {
            $item = $purchase->items()->create([
                'product_id' => $product?->id,
                'category_id' => $validated['category_id'],
                'product_name' => $productName,
                'quantity' => $quantity,
                'unit' => $validated['unit'],
                'pieces_per_pack' => $piecesPerPack,
                'stock_quantity' => $stockQuantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
            ]);

            $purchase->total_amount = $purchase->items()->sum('total_price');
            $purchase->save();

            return $item->load('category');
        });

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully.',
            'item' => $this->formatItem($item),
            'total_amount' => (float) $purchase->fresh()->total_amount,
        ]);
    }

    public function updateItem(Request $request, $purchaseId, $itemId)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'in:pcs,carton,box,pack,jar,set,mala,poka'],
            'pieces_per_pack' => ['required', 'numeric', 'gt:0'],
            'unit_price' => ['required', 'numeric', 'gte:0'],
        ]);

        $purchase = TemporaryPurchase::findOrFail($purchaseId);
        $item = $purchase->items()->findOrFail($itemId);

        $quantity = (float) $validated['quantity'];
        $piecesPerPack = $validated['unit'] === 'pcs'
            ? 1
            : (float) $validated['pieces_per_pack'];

        $unitPrice = (float) $validated['unit_price'];
        $stockQuantity = $quantity * $piecesPerPack;
        $totalPrice = $quantity * $unitPrice;

        DB::transaction(function () use (
            $item,
            $purchase,
            $validated,
            $quantity,
            $piecesPerPack,
            $stockQuantity,
            $unitPrice,
            $totalPrice
        ) {
            $item->update([
                'category_id' => $validated['category_id'],
                'product_name' => $validated['product_name'],
                'quantity' => $quantity,
                'unit' => $validated['unit'],
                'pieces_per_pack' => $piecesPerPack,
                'stock_quantity' => $stockQuantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
            ]);

            $purchase->total_amount = $purchase->items()->sum('total_price');
            $purchase->save();
        });

        $item->refresh()->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully.',
            'item' => $this->formatItem($item),
            'total_amount' => (float) $purchase->fresh()->total_amount,
        ]);
    }

    private function formatItem($item): array
    {
        return [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'category_id' => $item->category_id,
            'category_name' => $item->category?->name,
            'product_name' => $item->product_name,
            'quantity' => (float) $item->quantity,
            'unit' => $item->unit,
            'pieces_per_pack' => (float) $item->pieces_per_pack,
            'stock_quantity' => (float) $item->stock_quantity,
            'unit_price' => (float) $item->unit_price,
            'total_price' => (float) $item->total_price,
        ];
    }

    public function deleteItem($purchaseId, $itemId)
    {
        $purchase = TemporaryPurchase::findOrFail($purchaseId);
        $item = $purchase->items()->findOrFail($itemId);

        DB::transaction(function () use ($purchase, $item) {
            $item->delete();

            $purchase->total_amount = $purchase->items()->sum('total_price');
            $purchase->save();
        });

        return response()->json([
            'success' => true,
            'message' => 'Product removed successfully.',
            'total_amount' => (float) $purchase->fresh()->total_amount,
        ]);
    }

    public function openDraft($id)
    {
        $purchase = TemporaryPurchase::with([
            'items.category',
            'images',
        ])->findOrFail($id);

        $products = Product::with('category')->orderBy('name')->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $temporaryPurchases = TemporaryPurchase::with([
            'items.category',
            'images',
        ])->latest()->get();

        // Prepare the items here instead of building a complex expression in Blade.
        $purchaseItems = $purchase->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'category_id' => $item->category_id,
                'category_name' => $item->category?->name,
                'product_name' => $item->product_name,
                'quantity' => (float) $item->quantity,
                'unit' => $item->unit,
                'pieces_per_pack' => (float) $item->pieces_per_pack,
                'stock_quantity' => (float) $item->stock_quantity,
                'unit_price' => (float) $item->unit_price,
                'total_price' => (float) $item->total_price,
            ];
        })->values();

        return view('credits.purchases.create', compact(
            'purchase',
            'products',
            'categories',
            'temporaryPurchases',
            'purchaseItems'
        ));
    }

    public function deleteDraft($id)
    {
        $purchase = TemporaryPurchase::with('images')->findOrFail($id);
        $imagePaths = $purchase->images->pluck('image_path')->toArray();

        DB::transaction(function () use ($purchase) {
            $purchase->delete();
        });

        foreach ($imagePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Temporary purchase bill deleted successfully.',
        ]);
    }

    public function confirmPurchase($id)
    {
        $permanentPurchase = DB::transaction(function () use ($id) {
            $temporaryPurchase = TemporaryPurchase::with([
                'items',
                'images',
            ])->lockForUpdate()->findOrFail($id);

            if ($temporaryPurchase->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => 'Please add at least one product before confirming.',
                ]);
            }

            $purchase = Purchase::create([
                'purchase_number' => $temporaryPurchase->purchase_number,
                'supplier_name' => $temporaryPurchase->supplier_name,
                'invoice_no' => $temporaryPurchase->invoice_no,
                'purchase_date' => $temporaryPurchase->purchase_date,
                'total_amount' => $temporaryPurchase->total_amount,
                'notes' => $temporaryPurchase->notes,
            ]);

            foreach ($temporaryPurchase->items as $temporaryItem) {
                $product = null;

                if ($temporaryItem->product_id) {
                    $product = Product::lockForUpdate()
                        ->find($temporaryItem->product_id);
                }

                if (!$product) {
                    $product = Product::whereRaw(
                        'LOWER(name) = ?',
                        [mb_strtolower($temporaryItem->product_name)]
                    )->lockForUpdate()->first();
                }

                if (!$product) {
                    $product = Product::create([
                        'name' => $temporaryItem->product_name,
                        'category_id' => $temporaryItem->category_id,
                        'unit' => 'pcs',
                        'purchase_price' => 0,
                        'selling_price' => 0,
                        'stock' => 0,
                        'low_stock' => 5,
                    ]);
                } else {
                    // Apply the category selected on the purchase form.
                    $product->category_id = $temporaryItem->category_id;
                }

                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $product->id,
                    'product_name' => $temporaryItem->product_name,
                    'quantity' => $temporaryItem->quantity,
                    'unit' => $temporaryItem->unit,
                    'pieces_per_pack' => $temporaryItem->pieces_per_pack,
                    'stock_quantity' => $temporaryItem->stock_quantity,
                    'unit_price' => $temporaryItem->unit_price,
                    'total_price' => $temporaryItem->total_price,
                ]);

                $product->stock = (float) $product->stock
                    + (float) $temporaryItem->stock_quantity;

                $product->purchase_price =
                    (float) $temporaryItem->unit_price
                    / (float) $temporaryItem->pieces_per_pack;

                $product->save();
            }

            foreach ($temporaryPurchase->images as $image) {
                PurchaseImage::create([
                    'purchase_id' => $purchase->id,
                    'image_path' => $image->image_path,
                ]);
            }

            $temporaryPurchase->delete();

            return $purchase;
        });

        return response()->json([
            'success' => true,
            'message' => 'Purchase confirmed successfully.',
            'purchase_id' => $permanentPurchase->id,
            'purchase_number' => $permanentPurchase->purchase_number,
            'redirect_url' => route(
                'credits.purchases.show',
                $permanentPurchase->id
            ),
        ]);
    }

    public function uploadImages(Request $request, $purchaseId)
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $purchase = TemporaryPurchase::findOrFail($purchaseId);
        $uploadedImages = [];
        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $purchase,
                &$uploadedImages,
                &$uploadedPaths
            ) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('purchase-bills', 'public');
                    $uploadedPaths[] = $path;

                    $image = $purchase->images()->create([
                        'image_path' => $path,
                    ]);

                    $uploadedImages[] = [
                        'id' => $image->id,
                        'url' => asset('storage/' . $image->image_path),
                    ];
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Bill images uploaded successfully.',
            'images' => $uploadedImages,
        ]);
    }

    public function saveDraft(Request $request, $id)
    {
        $request->validate([
            'images' => ['nullable', 'array'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $purchase = TemporaryPurchase::findOrFail($id);
        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $purchase,
                &$uploadedPaths
            ) {
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        $path = $file->store('purchase-bills', 'public');
                        $uploadedPaths[] = $path;

                        $purchase->images()->create([
                            'image_path' => $path,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('credits.purchases.drafts.open', $purchase->id)
            ->with('success', 'Temporary purchase bill and bill images saved successfully.');
    }
}
