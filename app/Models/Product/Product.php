<?php

namespace App\Models\Product;

use App\Models\Cart\CartItem;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'stock_quantity'];

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
