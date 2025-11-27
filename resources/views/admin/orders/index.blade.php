@extends('layouts.admin')

@section('title', 'Danh sách Đơn hàng')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Quản lý Đơn hàng</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">DANH SÁCH ĐƠN HÀNG</h6>
        
        {{-- BỘ LỌC TRẠNG THÁI (STATUS FILTER) --}}
        <div class="dropdown">
            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Lọc theo Trạng thái
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'all']) }}">Tất cả</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Chờ xử lý</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'processing']) }}">Đang xử lý</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'completed']) }}">Đã hoàn thành</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}">Đã hủy</a></li>
            </ul>
        </div>
        
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Mã ĐH</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Phương thức</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? $order->customer_name }}</td>
                        <td>{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</td>
                        <td>{{ strtoupper($order->payment_method) }}</td>
                        
                        {{-- LOGIC KIỂM TRA TRẠNG THÁI THANH TOÁN (Giữ nguyên) --}}
                        <td>
    @switch($order->status)
        @case('pending')
            <span class="badge bg-secondary">Chờ xử lý</span>
            @break
        @case('processing')
            <span class="badge bg-primary">Đang xử lý</span>
            @break
        @case('completed')
            <span class="badge bg-success">Đã hoàn thành</span>
            @break
        @case('cancelled')
            <span class="badge bg-danger">Đã hủy</span>
            @break
        @default
            <span class="badge bg-light text-dark">{{ $order->status }}</span>
    @endswitch
    
    {{-- Hiển thị thêm phương thức thanh toán nếu cần --}}
    @if($order->payment_method == 'cod')
        <small class="d-block text-muted">Thanh toán khi nhận hàng</small>
    @elseif($order->payment_method == 'vnpay')
        <small class="d-block text-primary">Thanh toán VNPay</small>
    @endif
</td>
                        
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Chi tiết</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection