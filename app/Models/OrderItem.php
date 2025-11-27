<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Laravel sẽ tự hiểu bảng là 'order_items', nhưng bạn có thể khai báo rõ
    protected $table = 'order_items';

    // Cho phép gán dữ liệu hàng loạt
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Thiết lập quan hệ ngược lại với Order (nếu cần)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Thiết lập quan hệ với Product (để lấy tên, ảnh sản phẩm)
    public function product()
    {
        return $this->belongsTo(Products::class, 'product_id'); // Hoặc Product::class nếu bạn đã đổi tên
    }
}
