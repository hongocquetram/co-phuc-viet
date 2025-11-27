<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Products;

class ProductController extends Controller
{
    // 1. Hiển thị danh sách tất cả sản phẩm
    public function index(Request $request)
    {
        // Khởi tạo query (chưa lấy dữ liệu ngay)
        $query = Products::query();

        // 1. LỌC THEO DANH MỤC (Loại áo)
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    // 2. LỌC THEO GIỚI TÍNH (Nam/Nữ)
    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

        // --- XỬ LÝ LỌC DANH MỤC ---
        // Kiểm tra xem trên URL có ?category=... không
        if ($request->has('category') && $request->category != null) {
            $categorySlug = $request->category;
            
            // Lọc sản phẩm có cột 'category' trùng với từ khóa trên URL
            $query->where('category', $categorySlug);
        }
        // Lấy tất cả sản phẩm (có thể thay get() bằng paginate(12) nếu muốn phân trang)
        $products = Products::paginate(9); 
        
        // Trả về view danh sách
        return view('products', compact('products'));
    }

    // 2. Xử lý tìm kiếm sản phẩm
    public function search(Request $request)
    {
        // Lấy từ khóa từ ô input có name="query"
        $searchKeyword = $request->input('query');

        // Tìm sản phẩm có tên GIỐNG từ khóa
        $products = Products::where('title', 'LIKE', "%{$searchKeyword}%")
                           ->orWhere('description', 'LIKE', "%{$searchKeyword}%") // Tìm thêm trong mô tả (tùy chọn)
                           ->paginate(9);

        // Trả về cùng 1 view với hàm index, nhưng có thêm biến searchKeyword để hiển thị thông báo
        return view('products', compact('products', 'searchKeyword'));
    }
}
