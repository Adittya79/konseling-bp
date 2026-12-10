<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use LogicException;

class Walas extends Model
{
    protected $table = 'table_walas';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(RoleAccount::resolveTableName($this->table));
    }

    protected $guarded = ['id'];

    protected $hidden = [
        'password',
    ];

    public function getKelasYangDiwalikelasiAttribute(): ?string
    {
        return $this->attributes['kelas_yang_diwalikelasi']
            ?? $this->attributes['Kelas Yang Di Walikelasi']
            ?? null;
    }

    public function setKelasYangDiwalikelasiAttribute(?string $kelas): void
    {
        foreach (['kelas_yang_diwalikelasi', 'Kelas Yang Di Walikelasi'] as $column) {
            if (Schema::hasColumn($this->getTable(), $column)) {
                $this->attributes[$column] = $kelas;

                return;
            }
        }

        throw new LogicException('Kolom kelas wali tidak ditemukan pada tabel wali kelas.');
    }

    public function rujukan()
    {
        return $this->hasMany(RujukanWalas::class, 'id_walas');
    }
}
