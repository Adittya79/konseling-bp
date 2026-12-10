<?php

namespace Database\Seeders;

use App\Models\GuruBp;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuruBpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $daftarGuruBp = [
            [
                'nama_lengkap' => 'Aditya Ramdani',
                'email' => 'adityaramdani@gmail.com',
                'password' => 'walas111',
            ],
            [
                'nama_lengkap' => 'Hapid Ridwan H',
                'email' => 'hapidridwan@gmail.com',
                'password' => 'walas222',
            ],
            [
                'nama_lengkap' => 'Kevin Firmansyah',
                'email' => 'kevinfirmansyah@gmail.com',
                'password' => 'walas333',
            ],
            [
                'nama_lengkap' => 'Fajar Fadillah M',
                'email' => 'fajarfadillah@gmail.com',
                'password' => 'walas444',
            ],
            [
                'nama_lengkap' => 'M. Raffy Athari',
                'email' => 'raffyathari@gmail.com',
                'password' => 'walas555',
            ],
        ];

        foreach ($daftarGuruBp as $guru) {
            GuruBp::updateOrCreate(
                ['email' => $guru['email']],
                [
                    'nama_lengkap' => $guru['nama_lengkap'],
                    'password' => bcrypt($guru['password']),
                ]
            );
        }
    }
}
