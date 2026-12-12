<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RujukanWalas extends Model
{
    protected $table = 'table_rujukan_walas';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(RoleAccount::resolveTableName($this->table));
    }

    protected $fillable = [
        'id_walas',
        'id_daftar_siswa_walas',
        'no_wa',
        'no_hp_siswa',
        'no_hp_orang_tua',
        'alasan',
        'status',
        'nama_walas_pengirim',
        'kelas_walas_pengirim',
    ];

    public function walas()
    {
        return $this->belongsTo(Walas::class, 'id_walas');
    }

    public function daftarSiswaWalas()
    {
        return $this->belongsTo(DaftarSiswaWalas::class, 'id_daftar_siswa_walas');
    }

    public function jadwal()
    {
        return $this->hasOne(JadwalKonseling::class, 'id_rujukan_walas');
    }
}
