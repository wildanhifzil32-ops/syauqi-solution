<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Kaos',
                'description' => 'Koleksi kaos pria dan wanita.',
            ],
            [
                'name' => 'Kemeja',
                'description' => 'Koleksi kemeja kasual dan formal.',
            ],
            [
                'name' => 'Hoodie',
                'description' => 'Koleksi hoodie dan sweater.',
            ],
            [
                'name' => 'Celana',
                'description' => 'Koleksi celana pria dan wanita.',
            ],
            [
                'name' => 'Jaket',
                'description' => 'Koleksi jaket untuk berbagai aktivitas.',
            ],
            [
                'name' => 'Fashion Wanita',
                'description' => 'Koleksi pakaian khusus wanita.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
