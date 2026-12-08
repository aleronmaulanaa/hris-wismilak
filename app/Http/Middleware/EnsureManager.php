<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * BR-04: hanya pegawai dengan jabatan iskepaladepartement = 1 yang boleh lewat.
 * Dipasang setelah middleware auth, jadi user di sini pasti sudah login.
 */
class EnsureManager
{
    public const FORBIDDEN_MESSAGE = 'Halaman ini hanya dapat diakses oleh Manager (kepala departemen).';

    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isManager(), Response::HTTP_FORBIDDEN, self::FORBIDDEN_MESSAGE);

        return $next($request);
    }
}
