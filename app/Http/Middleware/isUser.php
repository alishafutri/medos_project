<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class isUser
{
    public function handle(Request $request, Closure $next)
    {
        // Pastikan sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Pastikan role user = 'user'
        if (auth()->user()->role !== 'user') {
            abort(404);
            // atau bisa redirect('home'); 
        }

        return $next($request);
    }
}
