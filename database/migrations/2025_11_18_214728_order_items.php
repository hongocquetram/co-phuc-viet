<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Khóa ngoại liên kết với bảng orders
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Khóa ngoại liên kết với bảng products
            $table->foreignId('product_id')->constrained()->onDelete('restrict'); 
            
            $table->integer('quantity'); // Số lượng sản phẩm
            $table->decimal('price', 10, 2); // Giá bán tại thời điểm đặt hàng (RẤT QUAN TRỌNG)
            
            $table->timestamps();
            
            // Đảm bảo không có 2 dòng trùng order_id và product_id
            $table->unique(['order_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
