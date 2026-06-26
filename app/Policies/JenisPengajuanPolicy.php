<?php

namespace App\Policies;

use App\Models\User;
use App\Models\JenisPengajuan;
use Illuminate\Auth\Access\HandlesAuthorization;

class JenisPengajuanPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the jenisPengajuan can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('list jenispengajuans');
    }

    /**
     * Determine whether the jenisPengajuan can view the model.
     */
    public function view(User $user, JenisPengajuan $model): bool
    {
        return $user->hasPermissionTo('view jenispengajuans');
    }

    /**
     * Determine whether the jenisPengajuan can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create jenispengajuans');
    }

    /**
     * Determine whether the jenisPengajuan can update the model.
     */
    public function update(User $user, JenisPengajuan $model): bool
    {
        return $user->hasPermissionTo('update jenispengajuans');
    }

    /**
     * Determine whether the jenisPengajuan can delete the model.
     */
    public function delete(User $user, JenisPengajuan $model): bool
    {
        return $user->hasPermissionTo('delete jenispengajuans');
    }

    /**
     * Determine whether the user can delete multiple instances of the model.
     */
    public function deleteAny(User $user): bool
    {
        return $user->hasPermissionTo('delete jenispengajuans');
    }

    /**
     * Determine whether the jenisPengajuan can restore the model.
     */
    public function restore(User $user, JenisPengajuan $model): bool
    {
        return false;
    }

    /**
     * Determine whether the jenisPengajuan can permanently delete the model.
     */
    public function forceDelete(User $user, JenisPengajuan $model): bool
    {
        return false;
    }
}
