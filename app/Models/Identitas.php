<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Identitas extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'user_id',
        'nik',
        'nama',
        'gender',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'agama',
        'status',
        'pekerjaan',
        'kewarganegaraan',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
