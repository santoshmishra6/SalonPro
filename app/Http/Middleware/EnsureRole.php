<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $hasRole = DB::table('salon_user')
            ->join('roles', 'salon_user.role_id', '=', 'roles.id')
            ->where('salon_user.user_id', $user->id)
            ->where('salon_user.status', 'active')
            ->where('roles.slug', $role)
            ->exists();

        if (!$hasRole) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}
