<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | @yield('title')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
        /* Bổ sung padding-top cho body bằng chiều cao Navbar */
        padding-top: 56px; 
        background-color: #f8f9fa;
    }
    
    .sidebar {
        width: 250px;
        /* THAY ĐỔI: Chiều cao 100vh là đúng, nhưng cần cách Navbar */
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        background-color: #343a40; 
        /* CÁCH NAVBAR: Dùng margin-top 56px để nội dung Sidebar không bị che */
        padding-top: 56px; 
    }
    
    .sidebar .nav-link {
        color: #ccc;
        padding: 10px 15px;
    }
    
    .sidebar .nav-link:hover {
        color: #FFD700;
        background-color: #495057;
    }
    
    .main-content {
        /* THAY ĐỔI: Đặt margin-left để nội dung không bị Sidebar che */
        margin-left: 250px; 
        /* Xóa padding-top cũ vì body đã có padding */
        padding: 15px; 
    }
    
    /* Xóa style không cần thiết này */
    .container-fluid {
        margin-top: 0 !important;
    }
    
    .nav-link.active {
        color: #FFD700 !important;
        border-left: 3px solid #FFD700;
        background-color: #495057;
    }
    </style>
    @yield('styles')
</head>
<body style="background-color: #f8f9fa;">

    {{-- ************** HEADER/NAVBAR ADMIN ************** --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #8E0E0E;">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.orders.index') }}">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            
            {{-- Tên người dùng và nút Logout --}}
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Xin chào, {{ Auth::user()->name ?? 'Admin' }}</span>
                <a href="#" onclick="document.getElementById('logout-form').submit();" class="btn btn-sm btn-outline-warning">
                    <i class="fas fa-sign-out-alt"></i> Đăng xuất
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;"> @csrf </form>
            </div>
        </div>
    </nav>
    {{-- ************************************************* --}}

    {{-- ************** SIDEBAR ĐIỀU HƯỚNG ************** --}}
<div class="sidebar">
    <ul class="nav flex-column">
        <li class="nav-item">
    <a class="nav-link @if(Route::is('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-tachometer-alt"></i> Thống kê
    </a>
        </li>

        <li class="nav-item">
            <a class="nav-link @if(Route::is('admin.orders.*')) active @endif" href="{{ route('admin.orders.index') }}">
                <i class="fas fa-box"></i> Quản lý Đơn hàng
                {{-- BỔ SUNG: Hiển thị badge số lượng đơn hàng mới (Chỉ hiển thị nếu số lượng > 0) --}}
                @if(isset($newOrderCount) && $newOrderCount > 0)
                    <span class="badge bg-danger rounded-pill float-end">{{ $newOrderCount }}</span>
                @endif
            </a>
        </li>
        {{-- ĐÃ SỬA: Thêm logic active cho Sản phẩm --}}
        <li class="nav-item">
            <a class="nav-link @if(Route::is('admin.products.*')) active @endif" href="{{ route('admin.products.index') }}">
                <i class="fas fa-tshirt"></i> Quản lý Sản phẩm
            </a>
        </li>
        {{-- ĐÃ SỬA: Thêm logic active cho Người dùng --}}
        <li class="nav-item">
            <a class="nav-link @if(Route::is('admin.users.*')) active @endif" href="{{ route('admin.users.index') }}">
                <i class="fas fa-users"></i> Quản lý Người dùng
            </a>
        </li>
    </ul>
</div>
{{-- ************************************************* --}}

    <div class="main-content">
        <div class="container-fluid mt-4">
            <div class="row">
                
                {{-- KHỐI THÔNG BÁO CHUNG --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                {{-- COLUMN NỘI DUNG CHÍNH --}}
                <div class="col-12">
                    @yield('content')
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>