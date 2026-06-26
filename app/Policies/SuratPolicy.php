<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Surat;
use Illuminate\Auth\Access\HandlesAuthorization;

class SuratPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the surat can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list surats');
    }

    /**
     * Determine whether the surat can view the model.
     */
    public function view(User $user, Surat $model): bool
    {
        return $user->hasPermissionTo('view surats');
    }

    /**
     * Determine whether the surat can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create surats');
    }

    /**
     * Determine whether the surat can update the model.
     */
    public function update(User $user, Surat $model): bool
    {
        return $user->hasPermissionTo('update surats');
    }

    /**
     * Determine whether the surat can delete the model.
     */
    public function delete(User $user, Surat $model): bool
    {
        return $user->hasPermissionTo('delete surats');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('delete surats');
    }

    /**
     * Determine whether the surat can restore the model.
     */
    public function restore(User $user, Surat $model): bool
    {
        return false;
    }

    /**
     * Determine whether the surat can permanently delete the model.
     */
    public function forceDelete(User $user, Surat $model): bool
    {
        return false;
    }
}
