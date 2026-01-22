<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->count() === 0) {
            $this->command->info('Нет категорий для создания товаров. Сначала запустите CategorySeeder.');
            return;
        }
        
        $products = [
            [
                'name' => 'Смартфон iPhone 16 Pro Max',
                'description' => 'Мощный смартфон с большим экраном и хорошей камерой',
                'price' => 79999.99,
                'category_id' => 1
            ],
            [
                'name' => 'Ноутбук Honor',
                'description' => 'Легкий и производительный ноутбук для работы и развлечений',
                'price' => 59999.99,
                'category_id' => 1
            ],
            [
                'name' => 'Наушники AirPods Pro 2',
                'description' => 'Беспроводные наушники с шумоподавлением',
                'price' => 14999.99,
                'category_id' => 1
            ],
            
            [
                'name' => 'Футболка Nike',
                'description' => 'Классическая хлопковая футболка',
                'price' => 499.99,
                'category_id' => 2
            ],
            [
                'name' => 'Джинсы Beefree',
                'description' => 'Джинсы зауженного кроя',
                'price' => 799.99,
                'category_id' => 2
            ],
            
            [
                'name' => 'Мастер и Маргарита',
                'description' => 'Роман Михаила Булгакова',
                'price' => 299.99,
                'category_id' => 3
            ],
            [
                'name' => 'Окаянные дни',
                'description' => 'Книга Ивана Бунина',
                'price' => 299.99,
                'category_id' => 3
            ],
            
            [
                'name' => 'Гантели 5кг',
                'description' => 'Пара гантелей по 5 кг',
                'price' => 699.99,
                'category_id' => 4
            ],
            [
                'name' => 'Скакалка',
                'description' => 'Профессиональная скакалка для тренировок',
                'price' => 99.99,
                'category_id' => 4
            ],
            
            [
                'name' => 'Набор посуды',
                'description' => 'Набор из 6 тарелок и 6 чашек',
                'price' => 699.99,
                'category_id' => 5
            ],
            [
                'name' => 'Садовый шланг',
                'description' => 'Шланг для полива длиной 20 метров',
                'price' => 299.99,
                'category_id' => 5
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
