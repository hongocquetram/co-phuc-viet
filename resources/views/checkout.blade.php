@extends('layouts.default')
@section('title', 'Thanh toán & Đặt hàng')

@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    /* Dán CSS ở Mục 1 vào đây nếu bạn không dùng file CSS riêng */
    .checkout-title { color: #8E0E0E; font-family: 'Merriweather', serif; font-weight: 700; }
    .card-summary { background-color: #F8F8F8; }
    .subtotal-row { font-size: 1.15rem; font-weight: bold; color: #8E0E0E; }
    .btn-checkout-confirm { background-color: #8E0E0E !important; color: #FFD700 !important; font-weight: bold; border: none; transition: background-color 0.2s; }
    .btn-checkout-confirm:hover { background-color: #b5292f !important; }
    .list-group-item { cursor: pointer; }

    /* --- CSS Cho Trang Thanh Toán (checkout.blade.php) --- */

/* Tiêu đề chính */
.checkout-title {
    color: #8E0E0E; /* Màu đỏ đô */
    font-family: 'Merriweather', serif;
    font-weight: 700;
}

/* Form */
.list-group-item {
    cursor: pointer;
}

/* Card tóm tắt đơn hàng */
.card-summary {
    background-color: #F8F8F8; /* Nền xám nhạt */
}

/* Các hàng tổng cộng */
.subtotal-row {
    font-size: 1.15rem;
    font-weight: bold;
    color: #8E0E0E; /* Màu đỏ đô */
}

/* Màu nút Xác nhận */
.btn-checkout-confirm {
    background-color: #8E0E0E !important; /* Đỏ đô */
    color: #FFD700 !important; /* Vàng kim */
    font-weight: bold;
    border: none;
    transition: background-color 0.2s;
}

.btn-checkout-confirm:hover {
    background-color: #b5292f !important; /* Đậm hơn khi hover */
}

/* Màu các trường thông tin đơn hàng */
.text-shipping {
    color: green;
}

.text-subtotal {
    color: #8E0E0E;
}
</style>
@endsection

@section('content')
<main class="container my-5" style="max-width: 1100px">
    <h2 class="mb-4 checkout-title">Xác nhận Thanh toán</h2>
    
    <div class="row">
        
        {{-- CỘT 1 (col-lg-8): THÔNG TIN VÀ FORM ĐẶT HÀNG (Giữ nguyên) --}}
        <div class="col-lg-8">
            <h4 class="mb-3">Thông tin nhận hàng</h4>
            
            <form action="{{ route('checkout.post') }}" method="POST">
                @csrf
                
                {{-- 1. Tên --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Họ và Tên</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name ?? '' }}" required>
                </div>
                
                {{-- 2. Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email ?? '' }}" required>
                </div>

                {{-- 3. Địa chỉ & Số điện thoại --}}
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label for="address" class="form-label">Địa chỉ</label>
                        <input type="text" class="form-control" id="address" name="address" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                </div>
                <div class="mb-3">
                <label for="pincode" class="form-label">Mã Pin/Khu vực</label>
                {{-- THÊM input name="pincode" --}}
                <input type="text" class="form-control" id="pincode" name="pincode" required> 
                </div>
                {{-- 4. Mã giảm giá --}}
                <div class="mb-4">
                    <label for="discount_code" class="form-label">Mã giảm giá (Nếu có)</label>
                    <input type="text" class="form-control" id="discount_code" name="discount_code">
                </div>

                <h4 class="mb-3">Phương thức thanh toán</h4>
                <div class="list-group mb-5">
                    <label class="list-group-item">
                        <input class="form-check-input me-1" type="radio" name="payment_method" value="cod" checked>
                        Thanh toán khi nhận hàng (COD)
                    </label>
                    <label class="list-group-item">
                        <input class="form-check-input me-1" type="radio" name="payment_method" value="vnpay">
                        Thanh toán online qua VNPay 
                        <img src="https://cdn.haitrieu.com/wp-content/uploads/2022/10/Icon-VNPAY-QR.png" height="20">
                    </label>
                </div>
            
                {{-- NÚT XÁC NHẬN --}}
                <button type="submit" class="btn btn-lg w-100 btn-checkout-confirm">
                    <i class="fas fa-check-circle"></i> XÁC NHẬN ĐẶT HÀNG
                </button>
            </form>
        </div>

        {{-- CỘT 2 (col-lg-4): TÓM TẮT ĐƠN HÀNG (ĐÃ SỬA LỖI TĨNH) --}}
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="card bg-light shadow-sm p-3 card-summary">
                <h4 class="d-flex justify-content-between align-items-center mb-3">
                    <span class="checkout-title">Đơn hàng của bạn</span>
                </h4>
                
                <ul class="list-group mb-3">
                    
                    {{-- 1. LẶP QUA CÁC SẢN PHẨM TRONG GIỎ HÀNG --}}
                    @foreach($cartItems as $item)
                    <li class="list-group-item d-flex justify-content-between lh-sm">
                        <div>
                            <h6 class="my-0">{{ $item->title }}</h6>
                            <small class="text-muted">x {{ $item->quantity }}</small>
                        </div>
                        <span class="text-muted">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</span>
                    </li>
                    @endforeach

                    {{-- 2. PHÍ VẬN CHUYỂN & TỔNG CỘNG --}}
                    @php 
                        // Các biến này cần được tính toán (hoặc lấy từ setting)
                        $shipping = 30000;
                        $discount = 0;
                        $grandTotal = $totalPrice + $shipping - $discount; // $totalPrice từ Controller
                    @endphp
                    
                    {{-- Tạm tính --}}
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Tạm tính</span>
                        <strong>{{ number_format($totalPrice, 0, ',', '.') }} đ</strong>
                    </li>
                    
                    {{-- Phí vận chuyển --}}
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Phí vận chuyển</span>
                        <span class="text-shipping">{{ number_format($shipping, 0, ',', '.') }} đ</span>
                    </li>

                    {{-- TỔNG CỘNG CUỐI CÙNG --}}
                    <li class="list-group-item d-flex justify-content-between subtotal-row">
                        <span class="subtotal-row">Tổng thanh toán</span>
                        <strong class="text-subtotal">{{ number_format($grandTotal, 0, ',', '.') }} đ</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</main>
@endsection