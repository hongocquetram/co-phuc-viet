@extends('layouts.default')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Sidebar (Giống trang index) --}}
        <div class="col-md-3 mb-4">
            <div class="list-group">
                <a href="#" class="list-group-item list-group-item-action">Thông tin tài khoản</a>
                <a href="{{ route('orders.index') }}" class="list-group-item list-group-item-action active">Đơn mua</a>
                <a href="#" class="list-group-item list-group-item-action">Đổi mật khẩu</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="list-group-item list-group-item-action text-danger">Đăng xuất</button>
                </form>
            </div>
        </div>

        {{-- Nội dung chính: Chi tiết đơn hàng --}}
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Chi tiết đơn hàng #{{ $order->id }}</h4>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>

            {{-- Thông tin chung --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold">Thông tin người nhận</h6>
                            <p class="mb-1"><strong>Tên:</strong> {{ $order->customer_name }}</p>
                            <p class="mb-1"><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                            <p class="mb-0"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
                        </div>
                        <div class="col-md-6 border-start">
                            <h6 class="fw-bold">Thông tin đơn hàng</h6>
                            <p class="mb-1"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                            <p class="mb-1"><strong>Phương thức TT:</strong> <span class="text-uppercase">{{ $order->payment_method }}</span></p>
                            <p class="mb-0">
                                <strong>Trạng thái:</strong> 
                                <span class="badge bg-{{ $order->status_class }}">{{ $order->status_text }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Danh sách sản phẩm --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">Sản phẩm đã mua</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sản phẩm</th>
                                <th class="text-center">Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->product && $item->product->image)
                                            {{-- Giả sử ảnh lưu ở assets/img/products --}}
                                            <img src="{{ asset('assets/img/products/' . $item->product->image) }}" 
                                                 alt="{{ $item->product->title }}" 
                                                 class="img-thumbnail me-3" 
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-box text-secondary"></i>
                                            </div>
                                        @endif
                                        
                                        <div>
                                            <p class="mb-0 fw-semibold">{{ $item->product->title ?? 'Sản phẩm không tồn tại' }}</p>
                                            {{-- Nếu có size/màu thì hiển thị ở đây --}}
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center align-middle">{{ $item->quantity }}</td>
                                <td class="text-end align-middle">{{ number_format($item->price, 0, ',', '.') }} đ</td>
                                <td class="text-end align-middle fw-bold">
                                    {{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Tổng tiền thanh toán:</td>
                                <td class="text-end fw-bold text-danger fs-5">
                                    {{ number_format($order->total_amount, 0, ',', '.') }} đ
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection