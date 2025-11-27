@extends('layouts.default')

@section('title', 'Lịch sử đơn hàng')

@section('style')
<style>
    /* Custom CSS cho trang đơn hàng */
    .sidebar-menu .list-group-item {
        border: none;
        padding: 12px 20px;
        margin-bottom: 5px;
        border-radius: 8px;
        color: #555;
        font-weight: 500;
        transition: all 0.2s;
    }
    .sidebar-menu .list-group-item:hover {
        background-color: #f8f9fa;
        color: #8E0E0E; /* Màu đỏ đô chủ đạo */
    }
    .sidebar-menu .list-group-item.active {
        background-color: #8E0E0E;
        color: #fff;
        box-shadow: 0 4px 6px rgba(142, 14, 14, 0.2);
    }
    .sidebar-menu .list-group-item i {
        width: 25px;
        text-align: center;
        margin-right: 10px;
    }
    
    .order-card {
        border-radius: 12px;
        border: 1px solid #eee;
        overflow: hidden;
    }
    .table-custom th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #444;
        border-bottom: 2px solid #eee;
        padding: 15px;
    }
    .table-custom td {
        padding: 15px;
        vertical-align: middle;
        color: #333;
    }
    .status-badge {
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .btn-view-detail {
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 0.9rem;
        transition: all 0.2s;
    }
    .btn-view-detail:hover {
        background-color: #8E0E0E;
        color: #fff;
        border-color: #8E0E0E;
    }
</style>
@endsection

@section('content')
<div class="bg-light py-5" style="min-height: 80vh;">
    <div class="container">
        <div class="row">
            
            {{-- SIDEBAR MENU TRÁI --}}
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-3 sidebar-menu">
                        <div class="d-flex align-items-center mb-4 px-2">
                            <div class="bg-light rounded-circle p-2 me-3">
                                <i class="fas fa-user fa-lg text-secondary"></i>
                            </div>
                            <div>
                                <p class="small text-muted mb-0">Tài khoản của</p>
                                <h6 class="mb-0 fw-bold text-truncate" style="max-width: 150px;">{{ Auth::user()->name }}</h6>
                            </div>
                        </div>
                        
                        <div class="list-group">
                            
                            <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action active">
                                <i class="fas fa-shopping-bag"></i> Đơn mua
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- NỘI DUNG CHÍNH --}}
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold text-dark mb-0">Lịch sử đơn hàng</h4>
                    <span class="badge bg-secondary">{{ $orders->total() }} đơn hàng</span>
                </div>

                @if($orders->isEmpty())
                    <div class="card border-0 shadow-sm text-center py-5 rounded-3">
                        <div class="card-body">
                            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Empty" width="80" class="mb-3 opacity-50">
                            <h5 class="text-muted fw-normal mb-3">Bạn chưa có đơn hàng nào</h5>
                            <a href="{{ route('products.index') }}" class="btn btn-danger px-4 py-2 rounded-pill">
                                <i class="fas fa-shopping-cart me-2"></i> Mua sắm ngay
                            </a>
                        </div>
                    </div>
                @else
                    <div class="card border-0 shadow-sm order-card">
                        <div class="table-responsive">
                            <table class="table table-hover table-custom mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col" class="ps-4">Mã đơn</th>
                                        <th scope="col">Ngày đặt</th>
                                        <th scope="col">Người nhận</th>
                                        <th scope="col" class="text-end">Tổng tiền</th>
                                        <th scope="col" class="text-center">Trạng thái</th>
                                        <th scope="col" class="text-center pe-4">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orders as $order)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-bold text-primary">#{{ $order->id }}</span>
                                        </td>
                                        <td class="text-muted">
                                            <i class="far fa-clock me-1"></i> {{ $order->created_at->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-medium">{{ $order->customer_name }}</span>
                                                <small class="text-muted" style="font-size: 0.8rem">{{ $order->customer_phone }}</small>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <span class="fw-bold text-danger">{{ number_format($order->total_amount, 0, ',', '.') }} đ</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="status-badge bg-{{ $order->status_class }} bg-opacity-10 text-{{ $order->status_class }}">
                                                {{ $order->status_text }}
                                            </span>
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-primary btn-view-detail btn-sm" title="Xem chi tiết">
                                                Xem <i class="fas fa-arrow-right ms-1" style="font-size: 0.8rem"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Phân trang --}}
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection