<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Khai báo các cột được phép gán giá trị hàng loạt.
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'created_at	',
        'updated_at',
        // Nếu có các cột khác trong bảng carts, bạn cũng nên liệt kê ở đây (ví dụ: 'quantity', 'options')
    ];
}
