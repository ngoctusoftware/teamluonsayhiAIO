<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $roleSlug = $request->user()?->role?->slug;

        if (! in_array($roleSlug, ['root', 'admin'], true)) {
            if ($request->expectsJson()) {
                abort(403, 'Bạn không có quyền vào hệ thống này');
            }

            return response()->view('errors.admin-access-denied', status: Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}
