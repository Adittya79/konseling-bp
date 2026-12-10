<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class CatatanKonseling extends Model
{
    protected $table = 'table_catatan_konseling';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(RoleAccount::resolveTableName($this->table));
    }

    protected $fillable = [
        'id_guru_bp',
        'id_siswa',
        'id_daftar_siswa_walas',
        'id_jadwal_konseling',
        'catatan',
        'tingkat_masalah',
        'tindak_lanjut',
    ];

    public function guruBp(): BelongsTo
    {
        return $this->belongsTo(GuruBp::class, 'id_guru_bp');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(siswa::class, 'id_siswa');
    }

    public function daftarSiswaWalas(): BelongsTo
    {
        return $this->belongsTo(DaftarSiswaWalas::class, 'id_daftar_siswa_walas');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalKonseling::class, 'id_jadwal_konseling');
    }
}
