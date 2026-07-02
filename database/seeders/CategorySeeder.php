<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Office',
                'description' => 'Office supplies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Home',
                'description' => 'Home products',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}