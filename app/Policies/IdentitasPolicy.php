<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Identitas;
use Illuminate\Auth\Access\HandlesAuthorization;

class IdentitasPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the identitas can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list allidentitas');
    }

    /**
     * Determine whether the identitas can view the model.
     */
    public function view(User $user, Identitas $model): bool
    {
        return $user->hasPermissionTo('view allidentitas');
    }

    /**
     * Determine whether the identitas can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create allidentitas');
    }

    /**
     * Determine whether the identitas can update the model.
     */
    public function update(User $user, Identitas $model): bool
    {
        return $user->hasPermissionTo('update allidentitas');
    }

    /**
     * Determine whether the identitas can delete the model.
     */
    public function delete(User $user, Identitas $model): bool
    {
        return $user->hasPermissionTo('delete allidentitas');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('delete allidentitas');
    }

    /**
     * Determine whether the identitas can restore the model.
     */
    public function restore(User $user, Identitas $model): bool
    {
        return false;
    }

    /**
     * Determine whether the identitas can permanently delete the model.
     */
    public function forceDelete(User $user, Identitas $model): bool
    {
        return false;
    }
}
