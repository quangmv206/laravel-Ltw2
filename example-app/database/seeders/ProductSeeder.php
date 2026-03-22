<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 4 sản phẩm đồng hồ giống trên giao diện của bạn
        for ($i = 1; $i <= 4; $i++) {
            DB::table('product')->insert([
                'category_id' => 1, // Mã 1 là Đồng hồ thông minh
                'brand_id' => 1, // Mã 1 là Apple
                'name' => 'Smart Watch Series ' . $i,
                'slug' => 'smart-watch-series-' . $i,
                'price_buy' => 5990000,
                'price_sale' => 4990000, // Giá hiển thị trên web
                'image' => 'smartwatch' . $i . '.png',
                'qty' => 100,
                'detail' => 'Đồng hồ thông minh thế hệ mới, tích hợp đo nhịp tim, chống nước...',
                'description' => 'Smart Watch Series ' . $i . ' mang đến trải nghiệm tuyệt vời.',
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}