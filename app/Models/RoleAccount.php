<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class RoleAccount extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    public const ROLE_TABLES = [
        'guru_bp' => 'table_guru_bp',
        'wali_kelas' => 'table_walas',
        'siswa' => 'table_siswa',
        'admin' => 'users',
    ];

    public const DASHBOARD_ROUTES = [
        'guru_bp' => 'dashboard_bk',
        'wali_kelas' => 'walas.dashboard_walas',
        'siswa' => 'dashboard_siswa',
        'admin' => 'admin.dashboard',
    ];

    public static function resolveTable(string $role): string
    {
        $canonicalTable = self::ROLE_TABLES[$role];
        return self::resolveTableName($canonicalTable);
    }

    public static function resolveTableName(string $canonicalTable): string
    {
        $legacyTables = [
            'table_guru_bp' => 'table__guru_bp',
            'table_walas' => 'table__walas',
            'table_siswa' => 'table__siswa',
            'table_rujukan_walas' => 'table__rujukan__walas',
            'table_book_mandiri' => 'table__book__mandiri',
            'table_catatan_konseling' => 'table__catatan__konseling',
        ];
        $legacyTable = $legacyTables[$canonicalTable] ?? str_replace('table_', 'table__', $canonicalTable);

        if (\Illuminate\Support\Facades\Schema::hasTable($canonicalTable)) {
            return $canonicalTable;
        }

        return \Illuminate\Support\Facades\Schema::hasTable($legacyTable)
            ? $legacyTable
            : $canonicalTable;
    }

    private string $role;

    public static function fromRole(string $role, object $record): self
    {
        $account = new self;
        $account->role = $role;
        $account->setTable(self::resolveTable($role));
        $account->setRawAttributes((array) $record, true);
        $account->exists = true;

        return $account;
    }

    public function getAuthIdentifier(): string
    {
        return $this->role.':'.$this->getKey();
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getNameAttribute(): ?string
    {
        return $this->attributes['nama_lengkap'] ?? $this->attributes['name'] ?? null;
    }

    public function setNameAttribute(string $name): void
    {
        $this->attributes[$this->role === 'admin' ? 'name' : 'nama_lengkap'] = $name;
    }
}
