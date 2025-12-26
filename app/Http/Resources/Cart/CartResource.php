<?php

namespace App\Http\Resources\Cart;

use App\Http\Resources\Product\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return  [
            'id'          => $this->id,
            'product'     => new ProductResource($this->product),
            'quantity'    => $this->quantity,
            'subtotal'    => $this->quantity * $this->product->price,
            'subtotal_fmt' => number_format($this->quantity * $this->product->price / 100, 2),
        ];
    }
}
