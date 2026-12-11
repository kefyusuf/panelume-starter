<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AdminResourcePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdminPanel();
    }

    public function view(User $user, Model $record): bool
    {
        return $user->canAccessAdminPanel();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPanel();
    }

    public function update(User $user, Model $record): bool
    {
        return $user->canAccessAdminPanel();
    }

    public function delete(User $user, Model $record): bool
    {
        return $user->canAccessAdminPanel();
    }
}
