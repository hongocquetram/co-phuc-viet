<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // 1. Hiển thị form đổi mật khẩu
    public function showChangePassword()
    {
        return view('profile.change-password');
    }

    // 2. Xử lý đổi mật khẩu
    public function updatePassword(Request $request)
    {
        // Validate dữ liệu đầu vào
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed', // confirmed sẽ check trường new_password_confirmation
        ], [
            'new_password.confirmed' => 'Mật khẩu xác nhận không trùng khớp.',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'
        ]);

        // Kiểm tra mật khẩu cũ có đúng không
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with("error", "Mật khẩu hiện tại không đúng!");
        }

        // Cập nhật mật khẩu mới
        $user = Auth::user(); // Lấy user hiện tại
        /** @var \App\Models\User $user */ // Hint cho IDE hiểu đây là model User
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with("success", "Đổi mật khẩu thành công!");
    }
}
