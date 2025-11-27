@extends("layouts.default")
@section('title', 'Trang chủ')

@section("style")
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
/* ... (Giữ nguyên các style cũ) ... */

/* Sửa lỗi CSS Banner và tối ưu */
.banner-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    margin-top: 20px; /* Sửa cú pháp CSS bị lỗi thành margin-top */
}

.banner-section {
    margin-top: 30px;
}

/* Định nghĩa style cho nút hành động trên trang chủ */
.btn-action-home {
    background-color: #8E0E0E; /* Nền đỏ đô */
    color: #FFD700 !important; /* Chữ vàng kim */
    font-weight: 600;
    border: 1px solid #8E0E0E;
    transition: all 0.2s;
    font-size: 0.9rem; 
    padding: 6px 12px;
}

.btn-action-home:hover {
    background-color: #b5292f; 
    border-color: #b5292f;
    color: #fff !important; 
}

/* Vùng chứa form mới */
.add-to-cart-section-clean {
    padding: 10px 16px 16px 16px;
    border-top: 1px dashed #f0f0f0;
}

/* ... (Giữ nguyên các style khác) ... */
</style>
@endsection

@section("content")

    {{-- PHẦN 1: BANNER TRÀN MÀN HÌNH --}}
    <div class="banner-section">
        <h2 class="text-center fw-bold" style="font-family: serif; color: #8E0E0E;"> CHÀO MỪNG BẠN ĐẾN VỚI CỔ PHỤC VIỆT</h2>
        <h3 class="text-center" style="font-family: serif; color: #8E0E0E;"> Nơi lưu giữ bản sắc dân tộc Việt Nam</h3>
        <img src="{{ asset('assets/img/home.png') }}" alt="Banner Cổ Phục Việt" class="banner-img"> 
    </div>

    {{-- PHẦN 2: SẢN PHẨM NỔI BẬT --}}
    <main class="container my-5" style="max-width: 1100px"> 
        <h2 class="text-center mb-5" style="font-family: serif; color: #8E0E0E;">SẢN PHẨM NỔI BẬT</h2>
        
        <section>
            <div class="row">

                @foreach($products as $product)
                    <div class="col-12 col-md-4 mb-4 d-flex">
                        <div class="product-card w-100">
                            
                            {{-- PHẦN ẢNH VÀ THÔNG TIN --}}
                            <a href="{{route('products.details', $product->slug)}}">
                                <img src="{{asset('assets/img/products/' . $product->image) }}" class="product-image" alt="{{$product->title}}">
                            </a>
                        
                            <div class="product-content">
                                <p class="product-title"><a href="{{route('products.details', $product->slug)}}">{{$product->title}}</a></p>
                                <div><p class="product-price">{{number_format($product->price, 0, ',', '.')}} đ</p></div>
                            </div>

                            {{-- PHẦN THÊM VÀO GIỎ HÀNG (Sử dụng code cũ) --}}
                            <div class="add-to-cart-section-clean">
                            
                                @auth
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex justify-content-center align-items-center">
                                        @csrf
                                        <input type="number" name="quantity" value="1" min="1" class="form-control text-center me-2" style="width: 70px;">
                                        <button type="submit" class="btn btn-action-home">
                                            <i class="fas fa-cart-plus"></i> Thêm
                                        </button>
                                    </form>
                                @endauth

                                @guest
                                    <div class="text-center">
                                        <a href="{{ route('login') }}" class="btn btn-action-home">
                                            <i class="fas fa-lock"></i> Đăng nhập để mua
                                        </a>
                                    </div>
                                @endguest

                            </div>
                            
                        </div>
                    </div>
                @endforeach
            </div>
            
            {{-- NÚT XEM TẤT CẢ SẢN PHẨM --}}
            <div class="text-center mt-4">
                <a href="{{ route('products.index') }}" class="btn btn-lg btn-action-home" style="padding: 10px 30px;">
                    Xem Tất Cả Sản Phẩm
                </a>
            </div>
        </section>
    </main>
@endsection