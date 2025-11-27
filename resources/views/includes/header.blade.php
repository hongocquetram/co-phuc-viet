

<style>
    /* --- 1. CSS CHO BANNER --- */
    .banner-section {
        width: 100%;
        margin-bottom: 40px;
        position: relative;
    }
    
    .banner-img {
        width: 100%;
        height: 550px;
        object-fit: cover;
        display: block;
    }

    /* --- 2. CSS CHO CARD SẢN PHẨM --- */
    .product-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    .product-card {
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        background-color: #fff;
        height: 100%;
    }

    .product-card:hover {
        box-shadow: 0 6px 12px rgba(0,0,0,0.15);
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
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .product-title a {
        text-decoration: none;
        color: #333;
    }

    .product-title a:hover {
        color: #FFD700;
    }

    .product-price {
        font-size: 1.1rem;
        font-weight: bold;
        color: #c9302c;
    }

    /* --- CSS CHO NAVBAR (Tông màu chính) --- */
    .custom-navbar {
        background-color: #8E0E0E; /* Nền đỏ đô đậm */
        padding: 10px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .brand-font {
        font-family: 'Merriweather', serif;
        font-weight: bold;
        font-size: 1.5rem;
        color: #FFD700 !important; /* Vàng kim */
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Chỉnh căn chỉnh Logo bên cạnh chữ */
    .navbar-brand img {
        margin-top: -3px; /* Căn chỉnh nhẹ */
    }

    /* --- Menu Links --- */
    .custom-navbar .nav-link {
        color: rgba(255,255,255,0.9) !important;
        font-weight: 500;
        margin: 0 5px;
        transition: all 0.3s;
    }

    .custom-navbar .nav-link:hover,
    .custom-navbar .nav-link.active {
        color: #FFD700 !important; /* Hover ra màu vàng kim */
    }
    
    /* --- Search Form --- */
    .search-form {
        width: 100%;
        max-width: 350px;
        margin-left: 20px; 
    }

    .search-form .form-control {
        border-radius: 20px 0 0 20px;
        border: none;
        padding-left: 15px;
    }

    .search-form .btn-search {
        background-color: #FFD700; /* Nền vàng kim */
        color: #8E0E0E; /* Màu chữ/icon đỏ đô */
        border-radius: 0 20px 20px 0;
        border: none;
        padding: 0 15px;
        transition: all 0.3s;
        display: flex;
        align-items: center; 
        justify-content: center;
    }
    
    .search-form .btn-search:hover {
        background-color: #fff;
        cursor: pointer;
    }

    .search-form .btn-search i {
        font-size: 18px; 
        color: #8E0E0E; /* Đỏ đô */
    }
    
    /* --- Dropdown Styles --- */
    .dropdown-menu {
        border: none;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 0;
        overflow: hidden;
    }

    .dropdown-item:hover {
        background-color: #FFD700; 
        color: #8E0E0E; 
        padding-left: 25px;
        transition: all 0.2s;
    }

    .navbar-nav {
      margin-left: 10px;
    }
    
    /* --- Dropdown Hover & Icon CSS --- */
    @media (min-width: 992px) {
        .navbar .nav-item.dropdown:hover .dropdown-menu { display: block; margin-top: 0; animation: fadeIn 0.3s ease; }
    }
    .dropdown-toggle::after { display: none !important; }
    .nav-link.dropdown-toggle { display: flex; align-items: center; }
    .nav-link.dropdown-toggle::after {
        content: "\f107";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        margin-left: 6px;
        transition: transform 0.3s;
        color: #FFD700;
    }
    .nav-item.dropdown:hover .nav-link.dropdown-toggle::after { transform: rotate(180deg); }

    /* --- Floating Social Bar --- */
    .floating-social { /* ... Giữ nguyên style ... */ }
    .social-btn { /* ... Giữ nguyên style ... */ }
    .social-btn:hover { background-color: #FFD700 !important; }
    
    /* ... (Tất cả responsive code của bạn) ... */

</style>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<nav class="navbar navbar-expand-lg navbar-dark custom-navbar">
  <div class="container">
    
    <a class="navbar-brand brand-font" href="{{ route('welcome') }}">
      <img class="d-inline-block align-text-top me-2" src="{{ asset('assets/img/logo.png') }}"
           alt="Logo Cổ Phục Việt" width="40" height="40">
      Cổ Phục Việt
    </a>

    <form class="d-flex mx-auto search-form" role="search" action="{{ route('products.search') }}" method="GET">
    <div class="input-group">
        <input class="form-control" type="search" name="query" value="{{ request('query') }}" placeholder="Tìm cổ phục..." aria-label="Search">
        <button class="btn btn-search" type="submit">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>
    </form>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarContent">
      
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('products.index') }}">Sản phẩm</a>
        </li>

        <li class="nav-item">
          <a class="nav-link position-relative" href="{{ route('cart.show') }}">
             Giỏ hàng
          </a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link position-relative" href="{{ route('orders.index') }}">
             Đơn hàng
          </a>
        </li>

        @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                <i class="fas fa-user">  </i> {{ Auth::user()->name ?? 'Tài khoản' }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('profile.change-password') }}">Đổi mật khẩu</a></li>

        <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-dark" href="{{ route('logout') }}">Đăng xuất</a></li>
            </ul>
          </li>
        @else
          <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('register') }}">Đăng ký</a>
          </li>
        @endauth
      </ul>
      
    </div>
  </div>
</nav>