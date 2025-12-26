<?php

namespace App\Actions;

use App\Http\Resources\Cart\CartResource;
use Illuminate\Support\Facades\Auth;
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
            return ['status'=>true, 'data'=>CartResource::collection($items)];
        } catch (\Exception $e) {
            Log::error('Error getting Cart Items: '.$e->getMessage());
            return ['status'=>false, "message"=>"Unable to get Cart items"];
        }


    }
}
