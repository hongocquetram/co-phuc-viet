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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Thông tin Khách hàng (lấy từ form)
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Khóa ngoại tới bảng users
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone', 20);
            $table->string('pincode', 10);
            $table->text('shipping_address');
            
            // Thông tin Đơn hàng
            $table->decimal('total_amount', 10, 2); // Tổng tiền (10 chữ số, 2 chữ số sau dấu thập phân)
            $table->string('payment_method')->default('cod'); // Ví dụ: cod, bank_transfer, momo...
            $table->string('status')->default('pending'); // Ví dụ: pending, processing, completed, cancelled
            
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('order_products', function (Blueprint $table){
            $table->id();
            $table->integer("order_id");
            $table->integer("product_id")->nullable();
            $table->integer("quantity")->nullable();
            $table->integer("price")->nullable();
            $table->timestamps();
            



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};