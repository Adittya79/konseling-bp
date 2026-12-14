<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\RoleAccount;
use App\Models\siswa;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:'.RoleAccount::resolveTable('siswa').',email',
                function (string $attribute, string $value, \Closure $fail): void {
                    if (
                        DB::table(RoleAccount::resolveTable('guru_bp'))->where('email', $value)->exists()
                        || DB::table(RoleAccount::resolveTable('wali_kelas'))->where('email', $value)->exists()
                        || DB::table(RoleAccount::resolveTable('admin'))->where('email', $value)->exists()
                    ) {
                        $fail('Alamat surel sudah digunakan.');
                    }
                },
            ],
            'kelas' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $student = siswa::create([
            'nama_lengkap' => $request->name,
            'email' => $request->email,
            'Asal Kelas' => $request->kelas,
            'password' => Hash::make($request->password),
        ]);

        $account = RoleAccount::fromRole('siswa', (object) $student->getAttributes());

        event(new Registered($account));

        Auth::login($account);

        return redirect(route('dashboard_siswa', absolute: false));
    }
}
