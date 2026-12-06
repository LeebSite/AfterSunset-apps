<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JamKerjaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // $user->role adalah relasi (objek Role), bukan string.
        // Sebelumnya `$user->role == 'Kasir'` tidak pernah cocok.
        if ($user && $user->role?->name === 'Kasir') {
            $now = Carbon::now();

            // Jam kerja kasir: 17:00 s.d. 05:00 (lewat tengah malam).
            // Di luar jam itu, tampilkan halaman jam-kerja.
            $hour = $now->hour;
            $inWorkingHours = $hour >= 17 || $hour < 5;

            if (! $inWorkingHours) {
                return response()->view('errors.jam-kerja');
            }
        }

        return $next($request);
    }
}
