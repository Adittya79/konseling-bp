<?php

namespace Tests\Feature\Auth;

use App\Models\RoleAccount;
use App\Models\siswa;

trait CreatesStudentAccount
{
    protected function createStudentAccount(): RoleAccount
    {
        $student = siswa::create([
            'nama_lengkap' => 'Test Student',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'Asal Kelas' => 'X-1',
        ]);

        return RoleAccount::fromRole('siswa', (object) $student->getAttributes());
    }
}
