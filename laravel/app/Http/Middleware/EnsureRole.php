<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        abort_unless($user && $user->is_active && $user->is_approved, 403);
        $role = $user->role;
        abort_unless($role, 403);

        $minimumLevel = DB::table('roles')
            ->whereIn('name', $roles)
            ->min('access_level');

        abort_unless(
            in_array($role->name, $roles, true)
            || ($minimumLevel !== null && $role->access_level >= $minimumLevel),
            403
        );

        return $next($request);
    }
}
