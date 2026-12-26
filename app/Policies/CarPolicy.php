<?php

namespace App\Policies;

use App\Models\Car;
use App\Models\User;

class CarPolicy
{
    public function viewAny(?User $user): bool
    {
        return $user !== null;
    }

    public function view(?User $user, Car $car): bool
    {
        return $car->published_at !== null
            && ! $car->published_at->isFuture();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Car $car): bool
    {
        return $user->id === $car->user_id;
    }

    public function delete(User $user, Car $car): bool
    {
        return $user->id === $car->user_id;
    }

    public function restore(User $user, Car $car): bool
    {
        return $user->id === $car->user_id;
    }

    public function forceDelete(User $user, Car $car): bool
    {
        return $user->id === $car->user_id;
    }
}