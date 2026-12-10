<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $guruBpTable = Schema::hasTable('table_guru_bp')
            ? 'table_guru_bp'
            : 'table__guru_bp';

        $walasTable = Schema::hasTable('table_walas')
            ? 'table_walas'
            : 'table__walas';

        DB::table($guruBpTable)->updateOrInsert(
            ['email' => 'gurubp@example.com'],
            [
                'nama_lengkap' => 'Guru BP',
                'password' => Hash::make('gurubp123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        );

        $walasData = [
            'nama_lengkap' => 'Wali Kelas',
            'password' => Hash::make('walas123'),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        foreach (['Kelas Yang Di Walikelasi', 'kelas_yang_diwalikelasi', 'kelas', 'asal_kelas'] as $column) {
            if (Schema::hasColumn($walasTable, $column)) {
                $walasData[$column] = 'XII RPL 1';
                break;
            }
        }

        DB::table($walasTable)->updateOrInsert(
            ['email' => 'walas@example.com'],
            $walasData,
        );
    }
}
