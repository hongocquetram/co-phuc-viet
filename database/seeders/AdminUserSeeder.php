<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Cổ Phục Việt',
            'email' => 'admin@localhost.com', // Đổi email này thành email của bạn
            'email_verified_at' => now(),
            'password' => Hash::make('password'), // Mật khẩu mặc định là 'password'
            'is_admin' => 1, // Gán quyền Admin
        ]);
        
        // (Tùy chọn: Thêm một user thường để test)
        User::create([
            'name' => 'Khách hàng Thường',
            'email' => 'user@localhost.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'is_admin' => 0,
        ]);
    
    }
}
