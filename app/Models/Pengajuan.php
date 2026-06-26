<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengajuan extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'user_id',
        'jenis_pengajuan_id',
        'data',
        'keperluan',
        'status',
        'keterangan',
    ];

    protected $searchableFields = ['*'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jenisPengajuan()
    {
        return $this->belongsTo(JenisPengajuan::class);
    }

    public function surat()
    {
        return $this->hasOne(Surat::class);
    }
}
