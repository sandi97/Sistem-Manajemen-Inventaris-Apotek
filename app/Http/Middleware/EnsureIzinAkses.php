<?php

namespace App\Http\Middleware;

use App\Models\Pengguna;
use App\Services\PermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIzinAkses
{
    public function __construct(private PermissionService $permissions)
    {
    }

    public function handle(Request $request, Closure $next, string $object, string $action): Response
    {
        $user = $request->user();

        abort_unless(
            $user instanceof Pengguna && $this->permissions->allows($user, $object, $action),
            Response::HTTP_FORBIDDEN
        );

        return $next($request);
    }
}
