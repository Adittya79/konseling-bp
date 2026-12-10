<?php

namespace App\Console\Commands;

use App\Models\RoleAccount;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an administrator account using hidden password input';

    public function handle(): int
    {
        $name = $this->ask('Nama admin');
        $email = strtolower(trim($this->ask('Email admin')));
        $password = $this->secret('Password admin (minimal 12 karakter)');

        $validator = Validator::make(
            compact('name', 'email', 'password'),
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    Rule::unique('users', 'email'),
                    function (string $attribute, string $value, \Closure $fail): void {
                        foreach (['guru_bp', 'wali_kelas', 'siswa'] as $role) {
                            if (DB::table(RoleAccount::resolveTable($role))->where('email', $value)->exists()) {
                                $fail('Email sudah digunakan oleh akun lain.');

                                return;
                            }
                        }
                    },
                ],
                'password' => ['required', 'string', 'min:12'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);

        $this->info('Akun admin berhasil dibuat. Password tidak ditampilkan.');

        return self::SUCCESS;
    }
}
