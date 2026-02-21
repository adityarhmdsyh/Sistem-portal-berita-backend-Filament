<?php

namespace Database\Seeders;

use App\Models\Categories;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatgeorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories =[
         ['name' => 'Teknologi', 'slug' => 'teknologi','description' => 'untuk berita teknologi'],
            ['name' => 'Olahraga', 'slug' => 'olahraga','description' => 'untuk berita olahraga'],
            ['name' => 'Politik', 'slug' => 'politik','description' => 'untuk berita politik'],
            ['name' => 'Bisnis', 'slug' => 'bisnis','description' => 'untuk berita bisnis'],
            ['name' => 'Gaya Hidup', 'slug' => 'gaya-hidup','description' => 'untuk berita gaya hidup'],
            ['name' => 'Hiburan', 'slug' => 'hiburan','description' => 'untuk berita hiburan'],
        ];

        foreach ($categories as $categories) {
           Categories::create($categories);
        }
    }
}
