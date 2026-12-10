<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JadwalKonseling extends Model
{
    protected $table = 'table_jadwal_konseling';

    protected $fillable = [
        'id_book_mandiri',
        'id_rujukan_walas',
        'jadwal_diajukan',
        'jadwal_konseling',
        'selesai_pada',
        'id_guru_bp',
    ];

    public function booking()
    {
        return $this->belongsTo(BookMandiri::class, 'id_book_mandiri');
    }

    public function rujukanWalas()
    {
        return $this->belongsTo(RujukanWalas::class, 'id_rujukan_walas');
    }

    public function guruBp()
    {
        return $this->belongsTo(GuruBp::class, 'id_guru_bp');
    }

    public function catatanKonseling(): HasOne
    {
        return $this->hasOne(CatatanKonseling::class, 'id_jadwal_konseling');
    }
}
