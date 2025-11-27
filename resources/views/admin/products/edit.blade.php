@extends('layouts.admin')

@section('title', 'Chỉnh sửa Sản phẩm')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Chỉnh sửa Sản phẩm: {{ $product->title }}</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="title" class="form-label">Tên Sản phẩm</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $product->title) }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-3">
                <label for="price" class="form-label">Giá (VNĐ)</label>
                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required min="0">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Ảnh Sản phẩm Hiện tại</label>
                <div>
                    <img src="{{ asset('storage/products/' . $product->image) }}" alt="Current Image" style="width: 150px; height: auto; margin-bottom: 10px; border: 1px solid #ccc;">                <label for="image" class="form-label">Đổi Ảnh Mới (Chọn file nếu muốn thay đổi)</label>
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description', $product->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <button type="submit" class="btn btn-success"><i class="fas fa-sync-alt"></i> Cập nhật Sản phẩm</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection