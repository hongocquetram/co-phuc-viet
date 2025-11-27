<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class VNPayController extends Controller
{
    public function createPayment(Request $request)
    {
        $vnp_TmnCode = env('VNP_TMN_CODE');
        $vnp_HashSecret = env('VNP_HASH_SECRET');
        $vnp_Url = env('VNP_URL');
        $vnp_Returnurl = route('vnpay.return');
        
        $vnp_TxnRef = $request->order_id; // Mã đơn hàng
        $vnp_Amount = $request->total_amount; // Số tiền
        
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];
        $startTime = date("YmdHis");
        $expire = date('YmdHis',strtotime('+15 minutes',strtotime($startTime)));

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => (int)$vnp_Amount * 100, // Ép kiểu int cho chắc chắn
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => "vn",
            "vnp_OrderInfo" => "Thanh toan don hang #" . $vnp_TxnRef,
            "vnp_OrderType" => "other",
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
            // "vnp_ExpireDate"=>$expire // Tạm thời đóng lại để tránh lỗi time server
        );

        // Sắp xếp mảng theo key (BẮT BUỘC)
        ksort($inputData);
        
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash =   hash_hmac('sha512', $hashdata, $vnp_HashSecret);
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        return redirect($vnp_Url);
    }

    public function vnpayReturn(Request $request)
    {
        // Logic xử lý trả về giữ nguyên hoặc sửa lại sau khi test xong bước tạo
        // Tạm thời dd() ra để xem kết quả thành công
        if($request->vnp_ResponseCode == "00") {
             // Cập nhật trạng thái đơn hàng ở đây
             $orderId = $request->vnp_TxnRef;
             $order = Order::find($orderId);
             if($order){
                 $order->status = 'processing'; // Đã thanh toán
                 $order->payment_method = 'vnpay';
                 $order->save();
             }
             return redirect()->route('welcome')->with('success', 'Thanh toán thành công!');
        }
        
        return redirect()->route('cart.show')->with('error', 'Lỗi thanh toán: ' . $request->vnp_ResponseCode);
    }
}