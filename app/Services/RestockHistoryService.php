<?php

namespace App\Services;

use App\Models\RestockHistory;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Throwable;

class RestockHistoryService
{
    /**
     * Store a restock history entry and update product stock atomically.
     *
     * @param array $data  // keys: user_id, product_id, price, amount, restocked_at, notes
     * @return RestockHistory
     *
     * @throws \Throwable
     */
    public function store(array $data): RestockHistory
    {
        return DB::transaction(function () use ($data) {
            // create restock record
            $history = RestockHistory::create([
                'user_id' => $data['user_id'],
                'product_id' => $data['product_id'],
                'price' => $data['price'],
                'amount' => $data['amount'],
                'restocked_at' => $data['restocked_at'] ?? now(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Update product stock. Adjust field names according to your Product model.
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            // Example: you may have 'stock' or 'quantity' column on products
            if (property_exists($product, 'stock') || array_key_exists('stock', $product->getAttributes())) {
                $product->stock = intval($product->stock) + intval($data['amount']);
            } elseif (property_exists($product, 'quantity') || array_key_exists('quantity', $product->getAttributes())) {
                $product->quantity = intval($product->quantity) + intval($data['amount']);
            } else {
                // Fallback: if your product doesn't have a stock field, throw an exception or handle as needed
                throw new \RuntimeException('Product model does not have a stock or quantity attribute to update.');
            }

            $product->save();

            return $history;
        });
    }

    /**
     * Delete a restock history record and optionally reverse stock change.
     * WARNING: reversing stock can cause negative stock if sales occurred after restock.
     */
    public function delete(RestockHistory $history, bool $reverseStock = false): void
    {
        DB::transaction(function () use ($history, $reverseStock) {
            if ($reverseStock) {
                $product = $history->product()->lockForUpdate()->first();
                if ($product) {
                    // reduce stock but prevent negative stock
                    $current = intval($product->stock ?? $product->quantity ?? 0);
                    $new = max(0, $current - intval($history->amount));
                    if (array_key_exists('stock', $product->getAttributes())) {
                        $product->stock = $new;
                    } else {
                        $product->quantity = $new;
                    }
                    $product->save();
                }
            }

            $history->delete();
        });
    }
}
