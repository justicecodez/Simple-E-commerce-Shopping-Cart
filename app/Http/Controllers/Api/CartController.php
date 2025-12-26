<?php

namespace App\Http\Controllers\Api;

use App\Actions\CartActions;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cart\StoreRequest;
use App\Http\Requests\Cart\UpdateRequest;
use App\Models\Cart\CartItem;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class CartController extends Controller
{
    public function index(CartActions $cartActions)
    {
        $data = $cartActions->getCart();

        return Inertia::render('Cart/Cart', $data);
    }

    public function store(StoreRequest $request, CartActions $cartActions)
    {
        $validated = $request->validated();
        $data = $cartActions->store($validated);
        if (! $data['status']) {
            if (in_array('stock', $data)) {
                return back()->with('error', 'Not enough stock');
            }

            return back()->with('error', 'Unable to add to cart');
        }

        return redirect()->route('auth.cart');
    }

    public function update(UpdateRequest $request, CartActions $cartActions, CartItem $item)
    {
        Gate::authorize('update', $item);
        $validated = $request->validated();
        $data = $cartActions->updateQuantity($item, $validated);
        if (! $data['status']) {
            if (in_array('quantity', $data)) {
                return back()->with('error', 'Not enough stock');
            }

            return back()->with('error', 'Unable to update cart');
        }

        return redirect()->route('auth.cart');
    }

    public function destroy(CartItem $item, CartActions $cartActions)
    {
        Gate::authorize('delete', $item);
        $data = $cartActions->destroy($item);
        if (! $data['status']) {
            return back()->with('error', 'unable to delete item');
        }

        return redirect()->route('auth.cart');
    }
}
