<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = ['Apple', 'Samsung', 'Garmin', 'Xiaomi', 'Huawei'];
        foreach ($brands as $index => $brand) {
            DB::table('brand')->insert([
                'name' => $brand,
                'slug' => \Illuminate\Support\Str::slug($brand),
                'sort_order' => $index + 1,
                'description' => 'Thương hiệu công nghệ hàng đầu ' . $brand,
                'image' => 'brand_' . strtolower($brand) . '.png',
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}