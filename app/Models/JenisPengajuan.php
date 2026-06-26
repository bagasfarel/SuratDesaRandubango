<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisPengajuan extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = ['kode', 'nama_pengajuan', 'persyaratan'];

    protected $searchableFields = ['*'];

    protected $table = 'jenis_pengajuans';

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class);
    }
}
