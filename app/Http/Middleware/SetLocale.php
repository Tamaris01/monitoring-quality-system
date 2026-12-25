<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['id', 'en', 'zh_CN'];

        $locale = session('locale', 'id');

        if (!in_array($locale, $supportedLocales, true)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
