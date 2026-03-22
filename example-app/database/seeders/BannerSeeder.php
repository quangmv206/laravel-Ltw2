<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['name' => 'Công nghệ Đỉnh cao', 'position' => 'slideshow', 'desc' => 'Trong tầm tay bạn'],
            ['name' => 'Giảm Giá Sập Sàn Lên tới 50%', 'position' => 'advertise', 'desc' => 'Dành cho linh kiện máy tính'],
        ];

        foreach ($banners as $index => $banner) {
            DB::table('banner')->insert([
                'name' => $banner['name'],
                'link' => '/khuyen-mai',
                'sort_order' => $index + 1,
                'position' => $banner['position'],
                'description' => $banner['desc'],
                'image' => 'banner_' . ($index + 1) . '.png',
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}