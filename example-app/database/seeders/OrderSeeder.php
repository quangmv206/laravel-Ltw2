<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('order')->insert([
                'user_id' => 1,
                'name' => 'Người nhận ' . $i,
                'phone' => '098888888' . $i,
                'email' => 'nguoinhan' . $i . '@gmail.com',
                'address' => 'Địa chỉ giao hàng ' . $i,
                'note' => 'Giao giờ hành chính',
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}