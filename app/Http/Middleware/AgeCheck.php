<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AgeCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        // pastikan login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // asumsi ada kolom 'age'
        if ($user->age < 17) {
            return redirect('/')->with('error', '❌ Umur minimal 17 tahun!');
        }

        return $next($request);
    }
}
