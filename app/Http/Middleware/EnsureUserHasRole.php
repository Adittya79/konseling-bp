<?php

namespace App\Http\Middleware;

use App\Models\RoleAccount;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user instanceof RoleAccount && in_array($user->getRole(), $roles, true), 403);

        return $next($request);
    }
}
