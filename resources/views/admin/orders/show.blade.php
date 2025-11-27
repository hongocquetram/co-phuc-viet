@extends('layouts.admin')

@section('title', 'Chi tiết Đơn hàng #' . $order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Chi tiết Đơn hàng #{{ $order->id }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách
    </a>
</div>
<div class="row">
    
    {{-- CỘT 1: THÔNG TIN KHÁCH HÀNG & TRẠNG THÁI --}}
    <div class="col-md-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Thông tin Khách hàng</h6>
            </div>
            <div class="card-body">
                <p><strong>Khách hàng:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Điện thoại:</strong> {{ $order->customer_phone }}</p>
                <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
                <p><strong>Mã Pin:</strong> {{ $order->pincode }}</p>
            </div>
        </div>
        
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Cập nhật Trạng thái</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
    <label class="form-label">Trạng thái hiện tại:</label>
    @switch($order->status)
        @case('pending') <span class="badge bg-warning text-dark">Chờ xử lý</span> @break
        @case('processing') <span class="badge bg-primary">Đang xử lý</span> @break
        @case('completed') <span class="badge bg-success">Đã hoàn thành</span> @break
        @case('cancelled') <span class="badge bg-danger">Đã hủy</span> @break
    @endswitch
</div>
                {{-- FORM CẬP NHẬT TRẠNG THÁI --}}
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST"> {{-- Bạn cần tạo route POST/PUT cho chức năng này --}}
                    @csrf
                    @method('PUT') 
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái mới</label>
                        <select name="status" id="status" class="form-control">
                            <option value="pending" @if($order->status == 'pending') selected @endif>Chờ xử lý</option>
                            <option value="processing" @if($order->status == 'processing') selected @endif>Đang xử lý</option>
                            <option value="completed" @if($order->status == 'completed') selected @endif>Đã hoàn thành</option>
                            <option value="cancelled" @if($order->status == 'cancelled') selected @endif>Đã hủy</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success"><i class="fas fa-sync"></i> Cập nhật</button>
                </form>
            </div>
        </div>
    </div>

    {{-- CỘT 2: CHI TIẾT SẢN PHẨM VÀ TỔNG KẾT --}}
    <div class="col-md-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-light">
                <h6 class="m-0 font-weight-bold text-primary">Sản phẩm đã đặt</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>SL</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product->title ?? 'Sản phẩm đã xóa' }}</td>
                            <td>{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                {{-- KHỐI TỔNG KẾT --}}
                <div class="d-flex justify-content-end mt-4">
                    <div class="col-8">
                        <p><strong>Phương thức:</strong> {{ strtoupper($order->payment_method) }}</p>
                        <p><strong>Tổng cộng:</strong> <span class="h5 text-danger">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span></p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection