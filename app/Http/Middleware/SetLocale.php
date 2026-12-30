<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale($request->session()->get('locale', $request->user()->locale ?? 'en'));

        return $next($request);
    }
}
