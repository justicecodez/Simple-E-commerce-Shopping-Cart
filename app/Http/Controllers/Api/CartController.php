<?php

namespace App\Http\Controllers\Api;

use App\Actions\CartActions;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{

    public function index(CartActions $cartActions)
    {
        $data=$cartActions->getCart();
        return Inertia::render('Cart/Cart', $data);
    }
}

