<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderdetailSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            DB::table('orderdetail')->insert([
                'order_id' => $i,
                'product_id' => $i,
                'price' => 150000,
                'qty' => 2,
                'amount' => 300000,
            ]);
        }
    }
}