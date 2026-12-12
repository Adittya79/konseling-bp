<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DaftarSiswaWalas extends Model
{
    protected $table = 'table_kontak_walas';

    protected $fillable = [
        'id_walas',
        'nama_siswa',
        'kelas',
        'no_hp_siswa',
        'no_hp_orang_tua',
        'nis',
    ];

    public function walas()
    {
        return $this->belongsTo(Walas::class, 'id_walas');
    }

    public function catatanKonseling(): HasMany
    {
        return $this->hasMany(CatatanKonseling::class, 'id_daftar_siswa_walas');
    }
}
