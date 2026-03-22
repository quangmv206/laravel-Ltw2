<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('user')->insert([
                'name' => 'Thành viên ' . $i,
                'email' => 'user' . $i . '@example.com',
                'phone' => '091234567' . $i,
                'username' => 'taikhoan' . $i,
                'password' => bcrypt('123456'), // Mật khẩu mặc định
                'address' => 'Địa chỉ thành viên ' . $i,
                'image' => 'user' . $i . '.png',
                'roles' => ($i == 1) ? 'admin' : 'user', // Người đầu tiên làm admin
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}