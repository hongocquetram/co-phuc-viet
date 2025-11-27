<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Products;


class CartController extends Controller
{
    // Hàm này dùng cho route cart.show (Xem giỏ hàng)
    public function index()
    {
        // ... Logic hiển thị giỏ hàng ...
    }

    public function addToCart($id, Request $request)
    {
        $product = Products::find($id);
        $cart = session('cart', []);

        if(isset($cart[$id])) {
            $cart[$id] ['quantity'] = $cart[$id] ['quantity'] + 1;
        } else {
            $cart[$id] = [
            "title" => $product->title,
            "quantity" =>1,
            "price" => $product->price,
            "image" => $product->image,
            "description" => $product->description,
        ];
        }
        
        session()->put("cart", $cart);
        return redirect()->back()->with("success", "Đã thêm sản phẩm vào giỏ hàng");
    
    }

    public function cart(Request $request) {
        return view("cart");
    }



    // Hàm này dùng cho route cart.update
    public function update(Request $request, $id)
    {
        // 1. Validate số lượng
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ], [
            'quantity.required' => 'Số lượng không được để trống.',
            'quantity.min' => 'Số lượng phải lớn hơn 0.',
        ]);

        $newQuantity = $request->input('quantity');

        if ($newQuantity < 1) {
            return $this->remove($id); // Nếu số lượng < 1 thì xóa sản phẩm
        }

        // 2. Lấy tất cả các dòng của sản phẩm đó trong giỏ hàng của người dùng hiện tại
        $existingItems = Cart::where('user_id', auth()->user()->id)
                            ->where('product_id', $id)
                            ->get();

        $currentCount = $existingItems->count();
        
        // 3. Xử lý Logic cập nhật (Thêm/Bớt/Giữ nguyên số lượng dòng)
        if ($newQuantity > $currentCount) {
            // Cần thêm dòng: Tạo các dòng mới cho đến khi đủ $newQuantity
            $diff = $newQuantity - $currentCount;
            for ($i = 0; $i < $diff; $i++) {
                Cart::create([
                    'user_id' => auth()->user()->id,
                    'product_id' => $id,
                ]);
            }
        } elseif ($newQuantity < $currentCount) {
            // Cần bớt dòng: Xóa bớt các dòng thừa
            $diff = $currentCount - $newQuantity;
            
            // Lấy ID của các dòng cần xóa (ví dụ: lấy $diff dòng cuối cùng)
            $itemsToDelete = $existingItems->take($diff)->pluck('id');
            
            Cart::destroy($itemsToDelete);
        }
        
        // 4. Hoàn tất
        return redirect()->back()->with('success', 'Đã cập nhật số lượng thành công!');
    }

    /**
     * Xóa một sản phẩm khỏi giỏ hàng.
     * @param int $product_id ID của sản phẩm cần xóa
     */
    

    public function order(Request $request) {
        $order = Order::create([
            "user_id" => auth()->user()->id
        ]);
        $amount=0;
        foreach (session("cart") as $key =>$value) {
            $order->products()->create([
                "product_id" =>$key,
                "quantity" => $value["quantity"],
                "price" => $value["price"]
            ]);
            $amount = $amount +($value["quantity"]*$value["price"]);
        }
        $order->amount=$amount;
        $order->save();

        dd($order);
    }
    // Hàm này dùng cho route cart.remove
    public function remove($id)
    {
       // Xóa tất cả các dòng tương ứng với product_id và user_id hiện tại
        Cart::where('user_id', auth()->user()->id)
            ->where('product_id', $id)
            ->delete();

        return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
