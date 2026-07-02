<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sale;

class SaleSeeder extends Seeder
{
     public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {

            $product = rand(1,10);
            $quantity = rand(1,5);

            Sale::create([
                'product_id'=>$product,
                'quantity'=>$quantity,
                'total_price'=>$quantity * rand(20,300),
                'sale_date'=>now()->startOfMonth()->addDays(rand(0, now()->day-1)),
            ]);
        }
    }
}
