<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = "orders";
    // Khai báo fillable để dùng được hàm create()
    protected $fillable = [
        'user_id', 
        'customer_name',    // Thêm vào
        'customer_email',   // Thêm vào
        'shipping_address', // Thêm vào
        'pincode',          // Thêm vào
        'customer_phone',   // Thêm vào
        'total_amount',     // Sửa 'amount' thành 'total_amount' cho khớp với Controller
        'payment_method',   // Thêm vào
        'status',
    ];
    
    protected $guarded = [''];

    // Mối quan hệ với Khách hàng (User)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusTextAttribute()
    {
        $status = [
            'pending'    => 'Chờ xác nhận',
            'processing' => 'Đang xử lý',
            'completed'  => 'Đã giao hàng',
            'cancelled'  => 'Đã hủy',
            'cod'        => 'Chờ thanh toán' // Nếu có trường hợp này
        ];
        return $status[$this->status] ?? 'Không xác định';
    }
    // Helper để lấy màu sắc badge trạng thái (Bootstrap class)
    public function getStatusClassAttribute()
    {
        $class = [
            'pending'    => 'warning', // Màu vàng
            'processing' => 'info',    // Màu xanh dương
            'completed'  => 'success', // Màu xanh lá
            'cancelled'  => 'danger'   // Màu đỏ
        ];
        return $class[$this->status] ?? 'secondary';
    }

    // Mối quan hệ với Chi tiết đơn hàng (Order Items)
    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function products()
    {
        return $this->hasMany(OrderProduct::class);
    }
}
