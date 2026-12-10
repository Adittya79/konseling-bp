<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruBp extends Model
{
    protected $table = 'table_guru_bp';

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->setTable(RoleAccount::resolveTableName($this->table));
    }

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'tingkat',
        'no_wa',
    ];

    protected $hidden = [
        'password',
    ];

    public function catatanKonseling()
    {
        return $this->hasMany(CatatanKonseling::class, 'id_guru_bp');
    }

    public function whatsappUrl(string $message): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->no_wa);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }
}
