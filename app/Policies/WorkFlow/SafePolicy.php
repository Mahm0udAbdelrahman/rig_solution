<?php

namespace App\Policies\WorkFlow;

use App\Models\User;
use App\Models\WorkFlow\Safe;
use Illuminate\Auth\Access\HandlesAuthorization;

class SafePolicy
{
    use HandlesAuthorization;

    public function before(User $user, $ability)
    {
        if ($user->isSuperAdmin()) {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return $user->hasPermission('safe', 'all');
    }

    public function view(User $user, Safe $safe)
    {
        return $user->hasPermission('safe', 'show');
    }

    public function create(User $user)
    {
        return $user->hasPermission('safe', 'create');
    }

    public function update(User $user, Safe $safe)
    {
        return $user->hasPermission('safe', 'edit');
    }

    public function delete(User $user, Safe $safe)
    {
        return $user->hasPermission('safe', 'delete');
    }

    public function approve(User $user, Safe $safe = null)
    {
        return $user->hasPermission('safe', 'approve') || $user->hasPermission('safe', 'all');
    }
}
