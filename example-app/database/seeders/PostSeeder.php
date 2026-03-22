<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('post')->insert([
                'topic_id' => 1,
                'title' => 'Bài viết tin tức ' . $i,
                'slug' => 'bai-viet-tin-tuc-' . $i,
                'detail' => 'Nội dung chi tiết của bài viết số ' . $i,
                'image' => 'post' . $i . '.png',
                'post_type' => 'post',
                'description' => 'Mô tả ngắn gọn bài viết ' . $i,
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}