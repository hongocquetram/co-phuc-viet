@extends("layouts.default")
@section("title", "Cổ Phục Việt - Giỏ hàng")
@section("style")
<style>
<style>
    /* * SỬA: Đổi ".cart-image" thành class mà bạn dùng trong HTML 
    * Tôi cũng sửa width: 500px (làm vỡ khung) thành 100%
    * và height: 300px (quá cao) thành 100% để nó vừa vặn
    */
    .card .img-fluid {
        width: 100%;       /* 100% chiều rộng của cột .col-md-4 */
        height: 100%;      /* 100% chiều cao của thẻ card */
        object-fit: cover; /* Giữ tỷ lệ, tự động cắt ảnh */
    }

    /* * SỬA: Đổi ".cart-content" và ".card-body"
    * thành class .card-body của Bootstrap
    * và gộp các thuộc tính lại
    */
    .card-body {
        border: none;
        padding: 16px; /* Lấy padding từ .cart-content cũ */
    }

    .card:hover {
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        transform: translateY(-5px);
        transition: all 0.3s ease;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .card-title a {
        text-decoration: none;
        color: #333;
    }

    .card-title a:hover {
        color: #007bff;
    }

    /* * SỬA: Đổi ".cart-price" thành ".card-text" 
    * (class đang chứa giá tiền)
    */
    .card-text {
        font-size: 1.1rem;
        font-weight: bold;
        color: #c9302c;
        margin-bottom: 0;
    }
    /* --- Bổ sung CSS cho Trang Giỏ hàng --- */

/* Màu sắc chính */
.main-color {
    color: #8E0E0E !important;
}

/* Nút hành động (Xóa/Cập nhật) */
.btn-action-cart {
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.2s;
}

/* Nút Xóa (Màu đỏ cảnh báo) */
.btn-remove {
    color: #dc3545; /* Đỏ Bootstrap */
}

.btn-remove:hover {
    color: #b5292f;
}

/* Nút Cập nhật (Màu xanh lá cây hoặc vàng kim) */
.btn-update {
    background-color: #FFD700; /* Vàng kim */
    color: #8E0E0E; /* Chữ đỏ đô */
}

/* Style cho Tổng cộng (Subtotal) */
.subtotal-row {
    font-size: 1.25rem;
    font-weight: bold;
    color: #8E0E0E; /* Màu đỏ đô */
}
</style>
@endsection

@section("content")
    {{-- Giả định biến $totalPrice đã được tính ở Controller --}}
    @php
        $totalPrice = 0; 
        // Nếu bạn dùng package giỏ hàng, hãy thay thế bằng Cart::total()
        // Biến $cartItems đã được Controller (OrderManager) truyền sang.
                        // Chúng ta chỉ cần khai báo biến kiểm tra rỗng dựa trên nó.
                        $cartIsEmpty = !isset($cartItems) || $cartItems->isEmpty(); 

                        // Đảm bảo $totalPrice được khởi tạo an toàn
                        $totalPrice = $totalPrice ?? 0;
    @endphp

    <main class="container my-5" style="max-width: 900px">
        <h2 class="text-center mb-5 main-color" style="font-family: serif;">GIỎ HÀNG CỦA BẠN</h2>

        {{-- ******************************************************* --}}
                    {{-- CHÈN THÔNG BÁO KHI GIỎ HÀNG TRỐNG --}}
                    {{-- ******************************************************* --}}
                   
                    @if ($cartIsEmpty)
                        <div class="alert alert-info text-center mt-4 p-4" style="background-color: #F3F3F3; color: #8E0E0E; border: 1px solid #8E0E0E; font-size: 1.1rem;">
                            <i class="fas fa-box-open me-2"></i> 
                            <strong>Giỏ hàng của bạn đang trống!</strong> Chưa có sản phẩm nào.
                            <br><a href="{{ route('welcome') }}" class="btn btn-sm btn-link mt-2" style="color: #8E0E0E;">Tiếp tục mua sắm ngay</a>
                        </div>
                    @endif
                    
                    
                    @unless ($cartIsEmpty)
                        {{-- Vòng lặp hiển thị các Card sản phẩm chỉ chạy khi giỏ hàng KHÔNG trống --}}
                        @foreach($cartItems as $cart)
                            {{-- ... (Các Card sản phẩm nằm ở đây) ... --}}
                        @endforeach
                    @endunless

        <section>
            <div class="row">
                <div class="col-12">

                    @foreach($cartItems as $cart)
                        @php
                            // Giả định tổng tiền theo sản phẩm
                            $subtotal = $cart->price * $cart->quantity;
                            $totalPrice += $subtotal;
                        @endphp

                        <div class="card mb-4 shadow-sm">
                            <div class="row g-0">
                                
                                {{-- CỘT 1: HÌNH ẢNH --}}
                                <div class="col-md-3">
                                    {{-- Đã sửa đường dẫn ảnh --}}
                                    <img src="{{ asset('assets/img/products/' . $cart->image) }}" class="img-fluid rounded-start" alt="{{ $cart->title }}">
                                </div>
                                
                                {{-- CỘT 2: THÔNG TIN & FORM HÀNH ĐỘNG --}}
                                <div class="col-md-9">
                                    <div class="card-body">
                                        
                                        <h5 class="card-title mb-3"><a href="{{route('products.details', $cart->slug)}}">{{$cart->title}}</a></h5>
                                        
                                        <div class="row align-items-center">
                                            
                                            {{-- GIÁ TIỀN & TỔNG CỘNG --}}
                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <p class="card-text">Giá: {{ number_format($cart->price, 0, ',', '.') }} đ</p>
                                                <p class="card-text subtotal-row">Tạm tính: {{ number_format($subtotal, 0, ',', '.') }} đ</p>
                                            </div>

                                            {{-- FORM SỬA SỐ LƯỢNG --}}
                                            <div class="col-md-4 mb-3 mb-md-0">
                                                <form action="{{ route('cart.update', $cart->product_id) }}" method="POST" class="d-flex align-items-center">
                                                    @csrf
                                                    {{-- Giả định route update dùng method PUT/PATCH --}}
                                                    @method('PUT') 
                                                    
                                                    <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" 
                                                           class="form-control form-control-sm text-center me-2" style="width: 70px;">
                                                    <button type="submit" class="btn btn-sm btn-update">Cập nhật</button>
                                                </form>
                                            </div>

                                            {{-- NÚT XÓA --}}
                                            <div class="col-md-4 text-md-end">
                                                <form action="{{ route('cart.remove', $cart->product_id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-action-cart btn-remove">
                                                        <i class="fas fa-trash-alt"></i> Xóa
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    {{-- KHỐI TỔNG CỘNG & THANH TOÁN --}}
                    <div class="card p-4 mt-5 shadow-lg">
                        <div class="d-flex justify-content-between subtotal-row mb-3">
                            <span>TỔNG CỘNG GIỎ HÀNG:</span>
                            <span>{{ number_format($totalPrice, 0, ',', '.') }} VNĐ</span>
                        </div>
                        
                        <a href="{{ route('checkout.show') }}" class="btn btn-lg btn-block" 
                           style="background-color: #8E0E0E; color: #FFD700; font-weight: bold;">
                            TIẾN HÀNH THANH TOÁN
                        </a>
                    </div>
                </div>
            </div>
            
            {{-- PHÂN TRANG (Nếu bạn có dùng phân trang cho giỏ hàng) --}}
            <div class="d-flex justify-content-center mt-5">
                {{$cartItems->links()}}
            </div>
        </section>
    </main>
@endsection