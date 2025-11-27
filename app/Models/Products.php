<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $table = "products";

    protected $fillable = [
        'title',
        'price',
        'image',
        'description',
        'slug', // Cần có slug để tránh lỗi khi tạo sản phẩm
        'category',
        'gender',
    ];
}
