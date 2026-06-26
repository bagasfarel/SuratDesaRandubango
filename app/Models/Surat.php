<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Surat extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'user_id',
        'pengajuan_id',
        'keperluan',
        'nama_usaha',
        'tanggungan',
        'rincian',
        'keterangan',
        'nama_pejabat',
        'jabatan',
        'status',
        'alasan',
        'no_kk',
        'kepala_keluarga',
    ];

    protected $searchableFields = ['*'];

    protected $casts = [
        'tanggungan' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
