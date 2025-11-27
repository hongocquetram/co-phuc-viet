<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthManager;
use App\Http\Controllers\ProductsManager;
use App\Http\Controllers\OrderManager;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\AdminManager;
use App\Http\Controllers\VNPayController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ProfileController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- 1. TRANG CHỦ ---
Route::get('/', [ProductsManager::class, "welcome"])->name("welcome");


// --- 2. SẢN PHẨM & TÌM KIẾM (Dùng ProductController mới nhất) ---
// Route hiển thị danh sách & Lọc
Route::get('/products', [ProductController::class, 'index'])->name('products.index'); 

// Route tìm kiếm (Nếu bạn tách riêng, còn không thì dùng chung index cũng được)
Route::get('/search', [ProductController::class, 'search'])->name('products.search');

// Chi tiết sản phẩm (Vẫn giữ ProductsManager nếu bạn chưa chuyển logic sang ProductController)
Route::get("/products/{slug}", [ProductsManager::class, "details"])->name("products.details");


// --- 3. AUTH (Đăng nhập/Đăng ký) ---
Route::get("login", [AuthManager::class, "login"])->name("login");
Route::post("login", [AuthManager::class, "loginPost"])->name("login.post");
Route::get("register", [AuthManager::class, "register"])->name("register");
Route::post("register", [AuthManager::class, "registerPost"])->name("register.post");
Route::get("logout", [AuthManager::class, "logout"])->name("logout"); // Logout nên dùng POST, nhưng GET cho tiện cũng được
Route::post ("logout", [AuthManager::class, "logout"])->name("logout"); 

// --- 4. CÁC ROUTE CẦN ĐĂNG NHẬP ---
Route::middleware("auth")->group(function() {
    
    // Giỏ hàng
    Route::get("/cart", [ProductsManager::class, "showCart"])->name("cart.show");
    Route::post("/cart/add/{id}", [ProductsManager::class, "addToCart"])->name("cart.add");
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Thanh toán (Checkout) - QUAN TRỌNG: Cặp route GET và POST
    Route::get('/checkout', [OrderManager::class, 'showCheckout'])->name('checkout.show');
    Route::post('/checkout', [OrderManager::class, 'checkoutPost'])->name('checkout.post');


    Route::get('/my-orders', [OrderHistoryController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{id}', [OrderHistoryController::class, 'show'])->name('orders.show');

    // --- CHANGE PASSWORD ---
    Route::get('/change-password', [ProfileController::class, 'showChangePassword'])->name('profile.change-password');
    Route::post('/change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');


});


// ... (Phần đầu giữ nguyên)

// --- 5. ADMIN ROUTE ---
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminManager::class, 'index'])->name('admin.dashboard'); 

    // Quản lý đơn hàng
    Route::get('/orders', [AdminManager::class, 'ordersIndex'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminManager::class, 'show'])->name('admin.orders.show');
    Route::put('/orders/{id}/status', [AdminManager::class, 'ordersUpdateStatus'])->name('admin.orders.updateStatus');

    // Quản lý sản phẩm
    Route::get('/products', [AdminManager::class, 'productsIndex'])->name('admin.products.index');
    Route::get('/products/create', [AdminManager::class, 'productsCreate'])->name('admin.products.create');
    Route::post('/products', [AdminManager::class, 'productsStore'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminManager::class, 'productsEdit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminManager::class, 'productsUpdate'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminManager::class, 'productsDestroy'])->name('admin.products.destroy');

    // Quản lý người dùng
    Route::get('/users', [AdminManager::class, 'usersIndex'])->name('admin.users.index');
    Route::get('/users/{id}/edit', [AdminManager::class, 'usersEdit'])->name('admin.users.edit');
    Route::put('/users/{id}', [AdminManager::class, 'usersUpdate'])->name('admin.users.update');
    Route::delete('/users/{id}', [AdminManager::class, 'usersDestroy'])->name('admin.users.destroy');
    
    // XÓA dòng bị lặp ở cuối file của bạn đi (Route::get('/orders'...))
});

// ... (Phần cuối giữ nguyên)

// Route tạo thanh toán (OrderManager chuyển hướng sang đây)
Route::get('/vnpay/create-payment', [VNPayController::class, 'createPayment'])->name('vnpay.create');

// Route nhận kết quả trả về từ VNPay (Phải khớp với VNP_RETURN_URL trong .env)
Route::get('/vnpay-return', [VNPayController::class, 'vnpayReturn'])->name('vnpay.return');