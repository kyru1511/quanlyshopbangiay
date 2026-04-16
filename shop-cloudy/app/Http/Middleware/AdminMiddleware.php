<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
{
    // Nếu đã đăng nhập và role = 1 (Admin) thì cho qua
    if (auth()->check() && auth()->user()->role == 1) {
        return $next($request);
    }
    // Nếu không phải admin, đuổi về trang chủ
    return redirect('/')->with('error', 'Bạn không có quyền truy cập!');
}
}
