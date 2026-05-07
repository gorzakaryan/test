<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;

class CheckIsAdmin
{

    public function handle(Request $request, Closure $next)
    {
        dd('ggggggggggg');
//        if (!auth()->check() || auth()->user()->role !== 'admin') {
//            abort(403, 'Forbidden');
//        }

        return $next($request);
    }

}
