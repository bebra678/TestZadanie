<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Электроника',
                'description' => 'Электронные устройства и гаджеты'
            ],
            [
                'name' => 'Одежда',
                'description' => 'Мужская и женская одежда'
            ],
            [
                'name' => 'Книги',
                'description' => 'Художественная и научная литература'
            ],
            [
                'name' => 'Спорт',
                'description' => 'Спортивные товары и инвентарь'
            ],
            [
                'name' => 'Дом и сад',
                'description' => 'Товары для дома и сада'
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
