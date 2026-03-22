<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('menu')->insert([
                'name' => 'Menu ' . $i,
                'link' => '/menu-' . $i,
                'table_id' => $i,
                'type' => 'custom',
                'created_by' => 1,
                'status' => 1,
                'created_at' => now(),
            ]);
        }
    }
}