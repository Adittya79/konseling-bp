<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AkunWalas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nama = 'Wali Kelas XII RPL 2';
        $email = 'walas@gmail.com';
        $password = Hash::make('walas123');
        $kelas_yang_diwalikelasi = 'XII RPL 2';

        $dataWalas = [
            'nama_lengkap' => $nama,
            'email' => $email,
            'password' => $password,
            'kelas_yang_diwalikelasi' => $kelas_yang_diwalikelasi,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('wali_kelas', 'kelas')){
            $dataWalas['kelas'] = 'XII RPL 2';
        } elseif (Schema::hasColumn('wali_kelas', 'kelas')) {
            $dataWalas['Asal Kelas'] = 'XII RPL 2';
        } elseif (Schema::hasColumn('wali_kelas', 'kelas')) {
            $dataWalas['asal_kelas'] = 'XII RPL 2';
        }

        DB::table('table__walas')->updateOrInsert(
            ['email' => $email],
            $dataWalas
        );

        if (Schema::hasTable('users')){
            $dataUser = [
                'name' => $nama,
                'email' => $email,
                'password' => $password,
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('users', 'role')) {
                $dataUser['role'] = 'wali_kelas';
            }

            DB::table('users')->updateOrInsert(
                ['email' => $email],
                $dataUser
            );
        }
    }
}
