<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    /**
     * Update stock of a product variant.
     */
    public function updateStock(Request $request, ProductVariant $productVariant)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $productVariant->update(['stock' => $request->stock]);

        return response()->json($productVariant);
    }

    /**
     * Adjust stock (add/subtract) of a product variant.
     */
    public function adjustStock(Request $request, ProductVariant $productVariant)
    {
        $request->validate([
            'type' => 'required|in:add,subtract', // 'add' or 'subtract'
            'quantity' => 'required|integer|min:1',
        ]);

        if ($request->type === 'add') {
            $productVariant->increment('stock', $request->quantity);
        } else {
            if ($productVariant->stock < $request->quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock for subtraction.'
                ]);
            }
            $productVariant->decrement('stock', $request->quantity);
        }

        return response()->json($productVariant);
    }
}