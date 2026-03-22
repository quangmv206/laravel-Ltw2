<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('contact')->insert([
                'user_id' => 1,
                'name' => 'Khách hàng ' . $i,
                'email' => 'khachhang' . $i . '@gmail.com',
                'phone' => '090000000' . $i,
                'title' => 'Tiêu đề liên hệ ' . $i,
                'content' => 'Nội dung cần hỗ trợ của khách hàng ' . $i,
                'replay_id' => 0,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}