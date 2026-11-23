<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\User;

/**
 * Hanya Owner/Manager yang boleh mengelola akun pengguna (FR-03).
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === Role::Owner;
    }

    public function view(User $user, User $model): bool
    {
        return $user->role === Role::Owner;
    }

    public function create(User $user): bool
    {
        return $user->role === Role::Owner;
    }

    public function update(User $user, User $model): bool
    {
        return $user->role === Role::Owner;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->role === Role::Owner && $user->isNot($model);
    }
}
