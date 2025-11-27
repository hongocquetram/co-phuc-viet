@extends('layouts.admin')

@section('title', 'Chỉnh sửa Người dùng')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Chỉnh sửa Người dùng: {{ $user->name }}</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Tên Người dùng</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-3">
                <label for="is_admin" class="form-label">Phân quyền</label>
                <select name="is_admin" id="is_admin" class="form-control">
                    <option value="0" @if(!$user->is_admin) selected @endif>Khách hàng (User)</option>
                    <option value="1" @if($user->is_admin) selected @endif>Quản trị viên (Admin)</option>
                </select>
                @error('is_admin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label">Mật khẩu (Để trống nếu không đổi)</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <button type="submit" class="btn btn-success"><i class="fas fa-sync-alt"></i> Cập nhật</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection