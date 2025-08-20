<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class isTechnician
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role == 'teknisi') {
            return $next($request);
        }

        abort(403, 'Akses hanya untuk teknisi.');
    }
}
