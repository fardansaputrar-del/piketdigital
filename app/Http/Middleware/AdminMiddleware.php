<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('toast', [
                'type' => 'warning',
                'message' => 'Silakan masuk dengan akun Administrator terlebih dahulu.',
            ]);
        }

        if (! Auth::user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Fitur ini hanya dapat diakses oleh Administrator.',
                ], 403);
            }

            return redirect()->route('dashboard')->with('toast', [
                'type' => 'error',
                'message' => 'Akses ditolak. Anda masuk sebagai akun Siswa dan tidak memiliki izin mengakses Halaman Admin.',
            ]);
        }

        return $next($request);
    }
}
