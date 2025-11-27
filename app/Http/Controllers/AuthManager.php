<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthManager extends Controller
{
    function login()
    {
        return view('auth.login');
    }

    function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            
            // 1. Lấy thông tin người dùng vừa đăng nhập
            $user = Auth::user();

            // 2. KIỂM TRA QUYỀN ADMIN (Dựa trên cột is_admin=1)
            if ($user->is_admin) {
                // Chuyển hướng Admin đến trang quản lý đơn hàng
                return redirect()->intended(route('admin.orders.index'));
            }
            
            // 3. Nếu là user thường, chuyển hướng về trang chủ
            return redirect()->intended(route('welcome'));
        }
        
        return redirect("login")
            ->with("error", "Invalid Email or Password");
    }

       
    function logout()
    {
        Auth::logout();
        return redirect("login");
    }

    function register()
    {
        return view('auth.register');
    }

    function registerPost(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);
        
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        if($user->save()){
            return redirect()->intended(route("login"))
                ->with("success", "You have been register successfully");        
            }
        return redirect(route("register"))->with("error", "Something went wrong");
    }
}
