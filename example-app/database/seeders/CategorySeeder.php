<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Đồng hồ thông minh', 'Laptop', 'Điện thoại', 'Phụ kiện', 'Camera'];
        foreach ($categories as $index => $cat) {
            DB::table('category')->insert([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat),
                'image' => 'category_' . ($index + 1) . '.png',
                'parent_id' => 0,
                'sort_order' => $index + 1,
                'description' => 'Chuyên cung cấp các dòng ' . $cat . ' chính hãng',
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}