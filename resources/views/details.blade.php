@section("style")
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    /* -------------------------------------- */
    /* CÁC STYLE CHUNG             */
    /* -------------------------------------- */

    /* Ảnh sản phẩm */
    .detail-image {
        width: 100%;
        border-radius: 8px; 
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        max-height: 600px; /* Thêm giới hạn để ảnh không quá cao */
        object-fit: cover;
    }
    
    /* Tên sản phẩm */
    .detail-title {
        font-family: 'Merriweather', serif; /* Dùng font sang trọng */
        font-size: 2.5rem;
        font-weight: 700;
        color: #3a0909ff; /* Đỏ đô */
        margin-bottom: 16px;
    }

    /* Giá sản phẩm */
    .detail-price {
        font-size: 1.75rem;
        font-weight: bold;
        color: #c9302c; /* Đỏ đậm */
        margin-bottom: 24px;
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }

    /* Mô tả */
    .detail-description {
        font-size: 1.1rem;
        line-height: 1.7;
    }

    /* -------------------------------------- */
    /* FORM & BUTTON             */
    /* -------------------------------------- */

    .add-to-cart-form {
        margin-top: 24px;
        padding-top: 24px;
        border-top: 1px solid #eee;
    }

    /* Định nghĩa lại nút hành động chính */
    .btn-action-main {
        background-color: #8E0E0E; /* Nền đỏ đô */
        color: #FFD700 !important; /* Chữ vàng kim */
        font-weight: 700;
        border: 1px solid #8E0E0E;
        transition: all 0.2s;
        text-transform: uppercase;
    }

    .btn-action-main:hover {
        background-color: #b5292f;
        border-color: #b5292f;
        color: #fff !important;
    }

    /* Căn chỉnh số lượng */
    .quantity-group {
        display: flex;
        align-items: center;
    }

    .quantity-group .form-control {
        width: 80px;
        text-align: center;
        border-color: #8E0E0E;
    }
    
    /* -------------------------------------- */
    /* ĐỒNG BỘ MÀU MESSAGE           */
    /* -------------------------------------- */

    /* Alert Success (Thông báo thêm thành công) */
    .alert-success {
        background-color: #E6F3E6; /* Nền xanh nhạt hơn */
        color: #28a745;
        border-color: #28a745;
    }
    
    /* Alert Danger (Thông báo lỗi) */
    .alert-danger {
        background-color: #F8D7DA;
        color: #dc3545;
        border-color: #dc3545;
    }
</style>
@endsection
@extends("layouts.default")

@section("title", $product->title)

{{-- [STYLE CSS ĐÃ SỬA Ở TRÊN] --}}

@section("content")
    <main class="container my-5" style="max-width: 1100px">
        <section>
            <div class="row">
                
                {{-- KHỐI THÔNG BÁO --}}
                @if(session()->has("success"))
                    <div class="alert alert-success col-12">
                        {{session()->get("success")}}
                    </div>
                @endif
                @if(session("error"))
                    <div class="alert alert-danger col-12">
                        {{session("error")}}
                    </div>
                @endif
                {{-- HẾT KHỐI THÔNG BÁO --}}

                {{-- ======== CỘT 1: HÌNH ẢNH (Bên trái) ======== --}}
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="{{ asset('assets/img/products/' . $product->image) }}" 
                        class="detail-image" 
                        alt="{{ $product->title }}">
                </div>

                {{-- ======== CỘT 2: NỘI DUNG (Bên phải) ======== --}}
                <div class="col-md-6">
                    <h1 class="detail-title">{{ $product->title }}</h1>

                    <p class="detail-price">
                        {{ number_format($product->price, 0, ',', '.') }} VNĐ
                    </p>

                    <p class="detail-description">
                        {!! nl2br(e($product->description)) !!}
                    </p>

                    {{-- Form Thêm vào giỏ hàng --}}
                    <div class="add-to-cart-form">
                        
                        @auth
                            {{-- 1. NẾU ĐÃ ĐĂNG NHẬP: Form POST tối ưu Flexbox --}}
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                
                                {{-- HÀNG 1: SỐ LƯỢNG --}}
                                <div class="quantity-group mb-3">
                                    <label for="quantity" class="form-label me-3"><b>Số lượng:</b></label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1">
                                </div>

                                {{-- HÀNG 2: NÚT THÊM VÀO GIỎ --}}
                                <button type="submit" class="btn btn-action-main w-100">
                                    <i class="fas fa-cart-plus"></i> Thêm vào giỏ hàng
                                </button>
                            </form>
                        @endauth

                        @guest
                            {{-- 2. NẾU CHƯA ĐĂNG NHẬP: Link đến trang Đăng nhập --}}
                            <p class="text-muted mb-2">
                                Bạn cần Đăng nhập để xem giá và mua hàng.
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-action-main btn-lg w-100">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập để mua hàng
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection