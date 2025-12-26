<?php

namespace App\Policies;

use App\Models\Cart\CartItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CartItemPolicy
{

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CartItem $item): bool
    {
        return $user->id === $item->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CartItem $item): bool
    {
        return $user->id === $item->user_id;
    }

}
