<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Products;
use Illuminate\Support\Facades\DB;

class ProductsManager extends Controller
{
     public function welcome()
    {
        // Lấy 3 sản phẩm đầu tiên (nổi bật)
        $products = Products::take(3)->get(); 
        
        // Trả về view 'welcome.blade.php' và truyền biến products
        return view('welcome', compact('products')); 
    
    }
    function index()
    {
        $products = Products::paginate(6);
        return view('products', compact('products'));
    }
    

    function details($slug)
    {
        $product = Products::where('slug', $slug)->first();
        return view('details', compact('product'));
    }

    function addToCart($id)
    {
        $cart = new Cart();
        $cart->user_id = auth()->user()->id;
        $cart->product_id = $id;
        if($cart->save()) {
            return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
        }

        return redirect()->back()->with('error', 'Đã xảy ra lỗi');
    }

    function showCart() 
    {
        $cartItems = DB::table("carts")
        ->join('products', 'carts.product_id',
             '=', 'products.id'
            )
            ->select(
                "carts.product_id", 
                DB::raw("count(*) as quantity"),
                'products.title', 
                'products.price', 
                'products.image', 
                'products.slug'
            )
            ->where("carts.user_id", auth()->user()->id)
            ->groupBy("carts.product_id",
            "products.title", 
            'products.price', 
            'products.image',
            'products.slug'
            )
            ->paginate(5);
        return view('cart', compact('cartItems'));
    }
}
