<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookMandiri extends Model
{
    protected $table = 'table_book_mandiri';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(RoleAccount::resolveTableName($this->table));
    }

    protected $fillable = [
        'id_siswa',
        'kategori',
        'no_wa',
        'alasan',
        'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(siswa::class, 'id_siswa');
    }

    public function jadwal()
    {
        return $this->hasOne(JadwalKonseling::class, 'id_book_mandiri');
    }
}
