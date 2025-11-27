<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\Products;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash; // Thêm cái này để update mật khẩu user không lỗi

class AdminManager extends Controller
{
    // --- 1. DASHBOARD (CHỈ THỐNG KÊ) ---
    public function index() 
    {
        // 1. Tổng đơn hàng
        $totalOrders = Order::count();

        // 2. Tổng doanh thu (Tính các đơn đã hoàn thành)
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');

        // 3. Tổng sản phẩm
        $totalProducts = Products::count();

        // 4. Tổng khách hàng (trừ admin)
        $totalCustomers = User::where('is_admin', 0)->count(); 

        return view('admin.dashboard', compact('totalOrders', 'totalRevenue', 'totalProducts', 'totalCustomers'));
    }

    // --- 2. QUẢN LÝ ĐƠN HÀNG (DANH SÁCH) ---
    public function ordersIndex(Request $request)
    {
        $query = Order::with('user');
            
        // Lọc theo trạng thái
        $status = $request->get('status');
        if ($status && $status != 'all') {
            $query->where('status', $status);
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.orders.index', compact('orders'));
    }

    // Chi tiết đơn hàng
    public function show($id)
    {
        $order = Order::with(['user', 'items'])->findOrFail($id); 
        return view('admin.orders.show', compact('order'));
    }

    // Cập nhật trạng thái đơn hàng
    public function ordersUpdateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,processing,completed,cancelled']);
        
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        
        return redirect()->back()->with('success', 'Đã cập nhật trạng thái đơn hàng thành công!');
    }
    
    // ========================================================
    // QUẢN LÝ SẢN PHẨM
    // ========================================================
    
    public function productsIndex()
    {
       $products = Products::orderBy('id', 'asc')->paginate(10); 
       return view('admin.products.index', compact('products'));
    }

    public function productsCreate()
    {
        return view('admin.products.create');
    }

    public function productsStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:products',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'description' => 'nullable|string',
        ]);
        
        $data = $request->except('image');
        $data['slug'] = Str::slug($request->title);
        
        $imagePath = 'default.jpg';
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public'); 
        }
        $data['image'] = $imagePath;
        $data['description'] = $request->description ?? '';

        Products::create($data);
        
        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm thành công!');
    }
    
    public function productsEdit($id)
    {
        $product = Products::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }
    
    public function productsUpdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:products,title,'.$id,
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Products::findOrFail($id);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        } else {
            $imagePath = $product->image;
        }

        $product->update([
            'title' => $request->title,
            'price' => $request->price,
            'image' => $imagePath,
            'description' => $request->description,
            'slug' => Str::slug($request->title), 
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }
    
    public function productsDestroy($id)
    {
        Products::destroy($id);
        return redirect()->route('admin.products.index')->with('success', 'Đã xóa sản phẩm thành công!');
    }
    
    // ========================================================
    // QUẢN LÝ NGƯỜI DÙNG
    // ========================================================
    
    public function usersIndex()
    {
       $users = User::orderBy('created_at', 'desc')->paginate(10);
       return view('admin.users.index', compact('users'));
    }

    public function usersEdit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }
    
    public function usersUpdate(Request $request, $id)
    {
       $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'is_admin' => 'required|boolean',
        ]);

        $user = User::findOrFail($id);
        
        $user->name = $request->name;
        $user->email = $request->email;
        $user->is_admin = $request->is_admin;
        
        if ($request->filled('password')) {
             $user->password = Hash::make($request->password);
        }
        $user->save();
        
        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công!');
    }
    
    public function usersDestroy($id)
    {
        if (auth()->user()->id == $id) {
            return redirect()->back()->with('error', 'Không thể tự xóa tài khoản quản trị của mình.');
        }
        User::destroy($id);
        return redirect()->route('admin.users.index')->with('success', 'Đã xóa người dùng thành công!');
    }
}