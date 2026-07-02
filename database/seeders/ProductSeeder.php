<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
     public function run(): void
    {
        Product::insert([
            ['category_id'=>1,'name'=>'Laptop','sku'=>'SKU001','stock'=>10,'price'=>950.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>1,'name'=>'Mouse','sku'=>'SKU002','stock'=>30,'price'=>20.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>1,'name'=>'Keyboard','sku'=>'SKU003','stock'=>20,'price'=>35.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>1,'name'=>'Monitor','sku'=>'SKU004','stock'=>15,'price'=>180.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'name'=>'Notebook','sku'=>'SKU005','stock'=>50,'price'=>5.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'name'=>'Printer','sku'=>'SKU006','stock'=>8,'price'=>220.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>2,'name'=>'Desk','sku'=>'SKU007','stock'=>6,'price'=>140.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'name'=>'Chair','sku'=>'SKU008','stock'=>12,'price'=>95.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'name'=>'Lamp','sku'=>'SKU009','stock'=>25,'price'=>40.00,'created_at'=>now(),'updated_at'=>now()],
            ['category_id'=>3,'name'=>'Shelf','sku'=>'SKU010','stock'=>7,'price'=>160.00,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
