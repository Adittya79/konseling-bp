<?php

namespace App\Auth;

use App\Models\RoleAccount;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use Illuminate\Support\Facades\DB;

class RoleUserProvider extends EloquentUserProvider
{
    public function retrieveById($identifier): ?UserContract
    {
        if (! is_string($identifier) || ! str_contains($identifier, ':')) {
            return parent::retrieveById($identifier);
        }

        [$role, $id] = explode(':', $identifier, 2);

        if (! isset(RoleAccount::ROLE_TABLES[$role]) || ! ctype_digit($id)) {
            return null;
        }

        $query = DB::table(RoleAccount::resolveTable($role))->where('id', $id);
        if ($role === 'admin') {
            $query->where('role', 'admin');
        }

        $record = $query->first();

        return $record ? RoleAccount::fromRole($role, $record) : null;
    }

    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): ?UserContract
    {
        $email = $credentials['email'] ?? null;

        if (! is_string($email)) {
            return null;
        }

        $matches = [];

        foreach (RoleAccount::ROLE_TABLES as $role => $table) {
            $query = DB::table(RoleAccount::resolveTable($role))->where('email', $email);
            if ($role === 'admin') {
                $query->where('role', 'admin');
            }

            $record = $query->first();

            if (! $record) {
                continue;
            }

            $account = RoleAccount::fromRole($role, $record);

            if (! isset($credentials['password']) || (
                is_string($credentials['password']) && $this->validateCredentials($account, $credentials)
            )) {
                $matches[] = $account;
            }
        }

        return count($matches) === 1 ? $matches[0] : null;
    }

    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?UserContract
    {
        if (! is_string($identifier) || ! str_contains($identifier, ':')) {
            return parent::retrieveByToken($identifier, $token);
        }

        $account = $this->retrieveById($identifier);
        $rememberToken = $account?->getRememberToken();

        return $rememberToken && hash_equals($rememberToken, $token) ? $account : null;
    }

    public function updateRememberToken(UserContract $user, #[\SensitiveParameter] $token): void
    {
        if (! $user instanceof RoleAccount) {
            parent::updateRememberToken($user, $token);

            return;
        }

        DB::table($user->getTable())->where('id', $user->getKey())->update([
            $user->getRememberTokenName() => $token,
        ]);

        $user->setRememberToken($token);
    }
}
