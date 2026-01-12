<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra nếu có tham số ?lang= trên URL
        if ($request->has('lang')) {
            $locale = $request->get('lang');
            Session::put('locale', $locale);
        }

        // Thiết lập ngôn ngữ từ Session, nếu không có thì dùng mặc định trong config/app.php
        App::setLocale(Session::get('locale', config('app.locale')));

        return $next($request);
    }
}
