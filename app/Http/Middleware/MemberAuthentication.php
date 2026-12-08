<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MemberAuthentication
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check() || Auth::user()->level != 0) {
            return redirect('/member/login');
        }

        return $next($request);
    }
}
