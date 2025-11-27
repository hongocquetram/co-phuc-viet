<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                       ->orderBy('created_at', 'desc')
                       ->paginate(9);
                       
        return view('orders.index', compact('orders'));
    }

    // Chi tiết một đơn hàng
    public function show($id)
    {
        // Lấy đơn hàng kèm theo sản phẩm bên trong (Eager Loading)
        $order = Order::with('items.product')
                      ->where('user_id', Auth::id())
                      ->where('id', $id)
                      ->firstOrFail();

        return view('orders.show', compact('order'));
    }
}
