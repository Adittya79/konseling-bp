<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class siswa extends Model
{
    protected $table = 'table_siswa';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(RoleAccount::resolveTableName($this->table));
    }
    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'Asal Kelas',
        'no_wa',
    ];
    protected $hidden = ['password'];

    public function bookMandiri()
    {
        return $this->hasMany(BookMandiri::class, 'id_siswa');
    }

    public function catatanKonseling()
    {
        return $this->hasMany(CatatanKonseling::class, 'id_siswa');
    }
}
