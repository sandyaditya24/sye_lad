<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $userRole = strtolower((string) $user->role);

        // Normalisasi peran pembeli/pelanggan agar kompatibel dengan kedua penamaan
        $normalizedRoles = array_map(fn($r) => strtolower(trim($r)), $roles);
        if (in_array('pembeli', $normalizedRoles, true) && !in_array('pelanggan', $normalizedRoles, true)) {
            $normalizedRoles[] = 'pelanggan';
        }
        if (in_array('pelanggan', $normalizedRoles, true) && !in_array('pembeli', $normalizedRoles, true)) {
            $normalizedRoles[] = 'pembeli';
        }

        if (in_array($userRole, $normalizedRoles, true)) {
            return $next($request);
        }

        // Arahkan kembali ke antarmuka sesuai peran masing-masing agar sesi tidak saling tertukar
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akses ditolak: Anda sedang login sebagai Admin, dialihkan ke Dashboard Admin.');
        }

        return redirect()->route('beranda')
            ->with('error', 'Akses ditolak: Anda tidak memiliki hak akses Administrator.');
    }
}