<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('topic')->insert([
                'name' => 'Chủ đề ' . $i,
                'slug' => 'chu-de-' . $i,
                'sort_order' => $i,
                'description' => 'Mô tả chủ đề ' . $i,
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}