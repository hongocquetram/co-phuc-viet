<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        // Lấy ID user đang đăng nhập
        $userId = Auth::id();

        // Lấy danh sách đơn hàng của user đó, sắp xếp mới nhất lên đầu
        // Dùng paginate(10) để phân trang nếu nhiều đơn
        $orders = Order::where('user_id', $userId)
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        return view('orders.index', compact('orders'));
    }
    
    public function show($id) {
        // Code phần xem chi tiết sau
    }
}
