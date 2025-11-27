<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Kiểm tra đã đăng nhập chưa
        if (!auth()->check()) {
            // Chưa đăng nhập thì chuyển hướng về trang đăng nhập
            return redirect(route('login'))->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        // 2. Kiểm tra cột is_admin (giả định cột này đã được thêm vào bảng users)
        if (!auth()->user()->is_admin) {
            // Không phải admin thì chuyển hướng về trang chủ
            return redirect(route('welcome'))->with('error', 'Bạn không có quyền truy cập trang quản trị.');
        }
        return $next($request);
    }
}
