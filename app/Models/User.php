<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasRoles;
    use Notifiable;
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'nik',
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $searchableFields = ['*'];

    protected $hidden = ['password'];

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function identitas()
    {
        return $this->hasOne(Identitas::class);
    }

    public function surats()
    {
        return $this->hasMany(Surat::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }
}
