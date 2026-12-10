<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarSiswaWalas extends Model
{
    protected $table = 'table_kontak_walas';

    protected $fillable = [
        'id_walas',
        'nama_siswa',
        'kelas',
        'no_hp',
        'email',
    ];

    public function walas()
    {
        return $this->belongsTo(Walas::class, 'id_walas');
    }
}
