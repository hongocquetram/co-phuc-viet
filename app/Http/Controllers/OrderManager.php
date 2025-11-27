<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Cart; 
use App\Models\Order;      // Sửa tên model thành Order (số ít)
use App\Models\OrderItem;


class OrderManager extends Controller
{
    function showCheckout()
    {
        // 1. Lấy dữ liệu giỏ hàng đã được nhóm (GROUP BY)
        $cartItems = DB::table("carts")
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->select(
                "carts.product_id", 
                DB::raw("count(*) as quantity"),
                'products.title', 
                'products.price',
                'products.slug', 
                'products.image' 
            )
            ->where("carts.user_id", auth()->user()->id)
            ->groupBy(
                "carts.product_id", 
                'products.title', 
                'products.price', 
                'products.slug', 
                'products.image'
            )
            ->get();

        // 2. Kiểm tra nếu giỏ hàng trống thì chuyển hướng
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Giỏ hàng trống! Vui lòng thêm sản phẩm để thanh toán.');
        }

        // 3. Tính toán tổng tiền
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // 4. Trả về view checkout với dữ liệu
        return view('checkout', compact('cartItems', 'totalPrice'));
    
    }

    function checkoutPost(Request $request) 
    {
        // 1. Lấy giỏ hàng
        $cartItems = DB::table("carts")
             ->join('products', 'carts.product_id', '=', 'products.id')
             ->select(
                 "carts.product_id", 
                 DB::raw("count(*) as quantity"),
                 'products.price'
             )
             ->where("carts.user_id", auth()->user()->id)
             ->groupBy("carts.product_id", 'products.price')
             ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Giỏ hàng trống!');
        }

        // Tính tổng tiền
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });
        // Kiểm tra nhanh: Nếu giỏ hàng lỗi giá, tổng sẽ bằng 0
        if ($totalPrice == 0) {
            return redirect()->back()->with('error', 'Lỗi tính toán giá tiền!');
        }

        DB::beginTransaction();

        try {
            // A. Tạo Đơn hàng chính (Order)
            $order = Order::create([
                'user_id'       => auth()->user()->id,
                'customer_name' => $request->name,
                'customer_email'=> $request->email,
                'shipping_address'=> $request->address,
                'pincode'       => $request->pincode,
                'customer_phone'=> $request->phone,
                'total_amount'  => $totalPrice,
                'payment_method'=> $request->payment_method ?? 'cod',
                'status'        => 'pending',
            ]);

            // B. Tạo Chi tiết Đơn hàng (Order Items)
            // --- KHU VỰC BẠN BỊ LỖI LÀ Ở ĐÂY ---
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->price,
                ]);
            }
            // ------------------------------------

            // C. Xóa giỏ hàng
            Cart::where('user_id', auth()->user()->id)->delete();

            DB::commit();

            //--- KIỂM TRA PHƯƠNG THỨC THANH TOÁN ---
            if ($request->payment_method == 'vnpay') {
                // Chuyển hướng sang Controller VNPay để xử lý
                // Truyền ID và Số tiền sang
                return redirect()->route('vnpay.create', [
                    'order_id' => $order->id, 
                    'total_amount' => $totalPrice
                ]);
            }

            // Nếu là COD (Thanh toán khi nhận hàng)
            return redirect()->route('welcome')->with('success', 'Đặt hàng thành công!');


        } catch (\Exception $e) {
            DB::rollBack();
            // Hiện lỗi ra màn hình để debug nếu còn lỗi khác
            dd($e->getMessage()); 
        }
    }
}