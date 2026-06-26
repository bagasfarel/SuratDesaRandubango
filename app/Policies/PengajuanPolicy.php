<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Pengajuan;
use Illuminate\Auth\Access\HandlesAuthorization;

class PengajuanPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the pengajuan can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list pengajuans');
    }

    /**
     * Determine whether the pengajuan can view the model.
     */
    public function view(User $user, Pengajuan $model): bool
    {
        return $user->hasPermissionTo('view pengajuans');
    }

    /**
     * Determine whether the pengajuan can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create pengajuans');
    }

    /**
     * Determine whether the pengajuan can update the model.
     */
    public function update(User $user, Pengajuan $model): bool
    {
        return $user->hasPermissionTo('update pengajuans');
    }

    /**
     * Determine whether the pengajuan can delete the model.
     */
    public function delete(User $user, Pengajuan $model): bool
    {
        return $user->hasPermissionTo('delete pengajuans');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('delete pengajuans');
    }

    /**
     * Determine whether the pengajuan can restore the model.
     */
    public function restore(User $user, Pengajuan $model): bool
    {
        return false;
    }

    /**
     * Determine whether the pengajuan can permanently delete the model.
     */
    public function forceDelete(User $user, Pengajuan $model): bool
    {
        return false;
    }
}
