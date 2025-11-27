@extends("layouts.default")
@section("title", "Cổ Phục Việt - Sản phẩm")

@section("style")
<style>
    /* --- 1. CSS CHO SIDEBAR (MỚI THÊM) --- */
    .sidebar-box {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        overflow: hidden;
        position: sticky;
        top: 20px; /* Giúp sidebar trượt theo khi cuộn trang */
    }

    .sidebar-title {
        background-color: #8E0E0E; /* Màu đỏ đô chủ đạo */
        color: #FFD700; /* Vàng kim */
        padding: 15px;
        margin: 0;
        font-size: 1.1rem;
        font-weight: bold;
        text-transform: uppercase;
        border-bottom: 3px solid #FFD700;
    }

    .category-list .list-group-item {
        border: none;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
        transition: all 0.3s;
        padding: 12px 20px;
        font-weight: 500;
    }

    .category-list .list-group-item:hover {
        background-color: #fff5f5; /* Nền hồng nhạt khi di chuột */
        color: #8E0E0E;
        padding-left: 25px; /* Hiệu ứng đẩy chữ sang phải */
    }

    /* Mục đang chọn (Active) */
    .category-list .list-group-item.active {
        background-color: #8E0E0E;
        color: #fff;
        border-color: #8E0E0E;
    }
    
    .category-list .list-group-item i {
        width: 20px;
        text-align: center;
        margin-right: 5px;
    }

    /* --- 2. CSS CŨ CỦA BẠN (GIỮ NGUYÊN) --- */
    .product-image {
        width: 100%;
        height: 350px; /* Giảm nhẹ chiều cao ảnh để cân đối với cột nhỏ hơn */
        object-fit: cover;
    }

    .product-card {
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        background-color: #fff;
        height: 100%; /* Giúp card bằng nhau */
    }

    .product-card:hover {
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        transform: translateY(-5px);
    }

    .product-content {
        padding: 16px;
        text-align: center;
    }

    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 8px;
        /* Cắt bớt nếu tên quá dài */
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 2.8rem; 
    }

    .product-title a { text-decoration: none; color: #333; }
    .product-title a:hover { color: #8E0E0E; }

    .product-price {
        font-size: 1.1rem;
        font-weight: bold;
        color: #c9302c;
        margin-bottom: 0;
    }

    .btn-action {
        background-color: #8E0E0E;
        color: #FFD700 !important;
        font-weight: 600;
        border: 1px solid #8E0E0E;
        transition: all 0.2s;
    }

    .btn-action:hover {
        background-color: #b5292f;
        border-color: #b5292f;
        color: #fff !important;
    }
    
    .title-decoration {
        font-family: serif; 
        color: #b5292f;
        border-bottom: 2px solid #eee;
        padding-bottom: 15px;
        margin-bottom: 30px !important;
    }
</style>
@endsection

@section("content")
    <main class="container" style="max-width: 1200px; margin-top: 30px;">
        
        {{-- TIÊU ĐỀ TRANG --}}
        <h2 class="text-center title-decoration">DANH SÁCH SẢN PHẨM</h2>

        <div class="row">
            
            {{-- ================================================= --}}
            {{-- CỘT 1: SIDEBAR DANH MỤC (Chiếm 3/12 phần màn hình) --}}
            {{-- ================================================= --}}
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="sidebar-box">
                    <h4 class="sidebar-title"><i class="fas fa-bars me-2"></i> Danh mục</h4>
                    
                    <div class="list-group list-group-flush category-list">
                        {{-- 1. TẤT CẢ SẢN PHẨM --}}
                        <a href="{{ route('products.index') }}" 
                           class="list-group-item list-group-item-action {{ !request('category') ? 'active' : '' }}">
                           <i class="fas fa-th-large"></i> Tất cả sản phẩm
                        </a>

                        {{-- 2. TRANG PHỤC CÁCH TÂN --}}
                        <a href="{{ route('products.index', ['category' => 'trang-phuc-cach-tan']) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == 'trang-phuc-cach-tan' ? 'active' : '' }}">
                           Trang phục cách tân
                        </a>

                        {{-- 3. TRANG PHỤC TRUYỀN THỐNG --}}
                        <a href="{{ route('products.index', ['category' => 'trang-phuc-truyen-thong']) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == 'trang-phuc-truyen-thong' ? 'active' : '' }}">
                            Trang phục truyền thống
                        </a>

                        {{-- 4. THỜI TRANG NAM --}}
                        <a href="{{ route('products.index', ['category' => 'nam']) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == 'nam' ? 'active' : '' }}">
                        Nam
                        </a>

                        {{-- 5. THỜI TRANG NỮ --}}
                        <a href="{{ route('products.index', ['category' => 'nu']) }}" 
                           class="list-group-item list-group-item-action {{ request('category') == 'nu' ? 'active' : '' }}">
                           Nữ
                        </a>

                        </a>
                    </div>
                </div>
            </div>


            {{-- ================================================= --}}
            {{-- CỘT 2: DANH SÁCH SẢN PHẨM (Chiếm 9/12 phần màn hình) --}}
            {{-- ================================================= --}}
            <div class="col-lg-9 col-md-8">
                
                {{-- HIỂN THỊ THÔNG BÁO TÌM KIẾM (NẾU CÓ) --}}
                @if(isset($searchKeyword))
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-search me-2"></i> Kết quả tìm kiếm cho: <strong>"{{ $searchKeyword }}"</strong> 
                        ({{ $products->count() }} sản phẩm)
                    </div>
                @endif

                <div class="row">
                    @if($products->isEmpty())
                        <div class="col-12 text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" alt="Empty" width="80" class="mb-3" style="opacity: 0.5">
                            <h5 class="text-muted">Không tìm thấy sản phẩm nào trong danh mục này.</h5>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-danger mt-3">
                                <i class="fa fa-arrow-left"></i> Xem tất cả sản phẩm
                            </a>
                        </div>
                    @else
                        @foreach($products as $product)
                            <div class="col-12 col-md-6 col-lg-4 mb-4 d-flex">
                                <div class="product-card w-100">
                                    {{-- ẢNH SẢN PHẨM --}}
                                    <a href="{{route('products.details', $product->slug)}}">
                                        <img src="{{asset('assets/img/products/' . $product->image) }}" class="product-image" alt="{{$product->title}}">
                                    </a>
                                
                                    {{-- NỘI DUNG --}}
                                    <div class="product-content">
                                        <p class="product-title"><a href="{{route('products.details', $product->slug)}}">{{$product->title}}</a></p>
                                        <div><p class="product-price">{{number_format($product->price, 0, ',', '.')}} đ</p></div>
                                        
                                        {{-- NÚT THÊM GIỎ HÀNG --}}
                                        <div class="add-to-cart-section mt-3">
                                            @auth
                                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="w-100">
                                                    @csrf
                                                    <div class="d-flex align-items-center justify-content-center mb-3">
                                                        <label for="quantity-{{ $product->id }}" class="form-label me-2 mb-0" style="font-size: 0.9rem">SL:</label>
                                                        <input type="number" id="quantity-{{ $product->id }}" name="quantity" value="1" min="1" class="form-control text-center" style="width: 60px; height: 30px;">
                                                    </div>
                                                    <button type="submit" class="btn btn-action w-100 btn-sm">
                                                        <i class="fas fa-cart-plus"></i> Thêm giỏ hàng
                                                    </button>
                                                </form>
                                            @endauth
                                            @guest
                                                <a href="{{ route('login') }}" class="btn btn-sm btn-action btn-block">
                                                    <i class="fas fa-lock"></i> Đăng nhập
                                                </a>
                                            @endguest
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                
                {{-- PHÂN TRANG --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->withQueryString()->links() }}
                </div>

            </div> {{-- Kết thúc cột 9 --}}
        </div> {{-- Kết thúc row --}}
    </main>
@endsection