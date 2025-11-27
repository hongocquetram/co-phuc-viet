@extends('layouts.admin')

@section('title', 'Quản lý Sản phẩm')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Quản lý Sản phẩm</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">DANH SÁCH SẢN PHẨM</h6>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-success">
            <i class="fas fa-plus"></i> Thêm Sản phẩm
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="width: 50px;">ID</th>
                        <th style="width: 100px;">Ảnh</th>
                        <th>Tên Sản phẩm</th>
                        <th>Giá (VNĐ)</th>
                        {{-- ĐÃ XÓA: Cột Ngày tạo (vì bạn đã xóa nó trong DB) --}}
                        <th style="width: 150px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->title }}" style="width: 80px; height: 80px; object-fit: cover;">
                        </td>
                        {{-- BỔ SUNG: Thêm cột Tên Sản phẩm --}}
                        <td>{{ $product->title }}</td> 
                        
                        {{-- CỘT GIÁ (Đã được căn chỉnh đúng vị trí) --}}
                        <td>{{ number_format($product->price, 0, ',', '.') }}</td>
                        
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning mb-1"><i class="fas fa-edit"></i> Sửa</a>
                            
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');"><i class="fas fa-trash"></i> Xóa</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection