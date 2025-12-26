<?php

namespace App\Actions;

use App\Http\Resources\Cart\CartResource;
use App\Jobs\Stock\LowStockAlertJob;
use App\Models\Cart\CartItem;
use App\Models\Product\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartActions
{
    /**
     * Create a new class instance.
     */
    public function getCart()
    {
        try {
            $items = Auth::user()->cartItems()->with('product')->get();

            return ['status' => true, 'data' => CartResource::collection($items)];
        } catch (\Exception $e) {
            Log::error('Error getting Cart Items: '.$e->getMessage());

            return ['status' => false, 'message' => 'Unable to get Cart items'];
        }
    }

    public function store(array $data)
    {
        try {
            $product = Product::findOrFail($data['product_id']);

            // prevent oversell
            if ($product->stock_quantity < $data['quantity']) {
                return ['status' => false, 'stock' => false, 'message' => 'Not enough stock'];
            }
            $item = Auth::user()->cartItems()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => DB::raw("LEAST(quantity + {$data['quantity']}, $product->stock_quantity)")]
            );

            // if first time, set exact quantity
            if ($item->wasRecentlyCreated) {
                $item->quantity = $data['quantity'];
                $item->save();
            }
            if ($product->stock_quantity <= 4) {
                LowStockAlertJob::dispatch($product);
            }

            return ['status' => true, 'message' => 'Add to cart successfully!'];
        } catch (\Exception $e) {
            Log::error('Error adding to cart: ', $e->getMessage());

            return ['status' => false, 'message' => 'unable to add to cart'];
        }
    }

    public function updateQuantity(CartItem $item, array $data)
    {
        try {
            if ($data['quantity'] <= 0) {
                $item->delete();

                return ['status' => true, 'message' => 'quantity updated successfully'];
            }
            if ($data['quantity'] > $item->product->stock_quantity) {
                return ['status' => false, 'quantity' => false, 'message' => 'Not enough stock.'];
            }

            $item->update(['quantity' => $data['quantity']]);
            if ($item->product->stock_quantity <= 4) {
                LowStockAlertJob::dispatch($item->product);
            }

            return ['status' => true, 'message' => 'quantity updated successfully'];
        } catch (\Exception $e) {
            Log::error('Error Updating Quanity: '.$e->getMessage());

            return ['status' => false, 'message' => 'unable to update cart'];
        }
    }

    public function destroy(CartItem $item)
    {
        try {
            $item->delete();

            return ['status' => true, 'message' => 'deleted successfully'];
        } catch (\Exception $e) {
            Log::error('Unable to delete item from cart: ', $e->getMessage());

            return ['status' => false, 'message' => 'Unable to delete item'];
        }
    }
}
