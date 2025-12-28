<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        Category::create(['name' => 'Electronique']);
        Category::create(['name' => 'Vêtements']);
        Category::create(['name' => 'Maison']);
    }
}


