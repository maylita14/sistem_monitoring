<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Peran
{
    public function handle(Request $request, Closure $next, string $peran)
    {
        abort_unless($request->user()->peran === $peran, 403, 'Anda tidak punya akses.');
        return $next($request);
    }
}