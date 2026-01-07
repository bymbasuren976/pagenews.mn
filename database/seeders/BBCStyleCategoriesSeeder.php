<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class BBCStyleCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Foreign key constraint-ийг түр хаах
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Хуучин категориудыг устгах
        Category::truncate();
        
        // Foreign key constraint-ийг дахин нээх
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // BBC маягийн категориуд
        $categories = [
            [
                'name' => 'Мэдээ',
                'slug' => 'news',
                'description' => 'Өнөөдрийн гол мэдээ мэдээлэл',
                'subcategories' => [
                    ['name' => 'Дотоод', 'slug' => 'domestic'],
                    ['name' => 'Гадаад', 'slug' => 'international'],
                    ['name' => 'Улс төр', 'slug' => 'politics'],
                    ['name' => 'Эдийн засаг', 'slug' => 'economy'],
                ]
            ],
            [
                'name' => 'Спорт',
                'slug' => 'sport',
                'description' => 'Спортын мэдээ, үр дүн',
                'subcategories' => [
                    ['name' => 'Хөл бөмбөг', 'slug' => 'football'],
                    ['name' => 'Сагс', 'slug' => 'basketball'],
                    ['name' => 'Бөх', 'slug' => 'wrestling'],
                    ['name' => 'Олимп', 'slug' => 'olympics'],
                ]
            ],
            [
                'name' => 'Бизнес',
                'slug' => 'business',
                'description' => 'Бизнес, эдийн засгийн мэдээлэл',
                'subcategories' => [
                    ['name' => 'Компани', 'slug' => 'companies'],
                    ['name' => 'Санхүү', 'slug' => 'finance'],
                    ['name' => 'Зах зээл', 'slug' => 'markets'],
                    ['name' => 'Технологи', 'slug' => 'tech-business'],
                ]
            ],
            [
                'name' => 'Инновац',
                'slug' => 'innovation',
                'description' => 'Технологи, шинжлэх ухаан',
                'subcategories' => [
                    ['name' => 'Технологи', 'slug' => 'technology'],
                    ['name' => 'Шинжлэх ухаан', 'slug' => 'science'],
                    ['name' => 'Орчин үе', 'slug' => 'future'],
                    ['name' => 'Байгаль орчин', 'slug' => 'environment'],
                ]
            ],
            [
                'name' => 'Соёл',
                'slug' => 'culture',
                'description' => 'Урлаг, соёл, зугаа цэнгэл',
                'subcategories' => [
                    ['name' => 'Кино', 'slug' => 'movies'],
                    ['name' => 'Хөгжим', 'slug' => 'music'],
                    ['name' => 'Урлаг', 'slug' => 'art'],
                    ['name' => 'Номын тавиур', 'slug' => 'books'],
                ]
            ],
            [
                'name' => 'Аялал',
                'slug' => 'travel',
                'description' => 'Аялал, жуулчлалын мэдээлэл',
                'subcategories' => [
                    ['name' => 'Газрууд', 'slug' => 'destinations'],
                    ['name' => 'Зөвлөгөө', 'slug' => 'tips'],
                    ['name' => 'Дэлхийгээр', 'slug' => 'around-world'],
                    ['name' => 'Монгол', 'slug' => 'mongolia-travel'],
                ]
            ],
            [
                'name' => 'Амьдрал',
                'slug' => 'lifestyle',
                'description' => 'Амьдралын хэв маяг, эрүүл мэнд',
                'subcategories' => [
                    ['name' => 'Эрүүл мэнд', 'slug' => 'health'],
                    ['name' => 'Хоол', 'slug' => 'food'],
                    ['name' => 'Загвар', 'slug' => 'fashion'],
                    ['name' => 'Гэр бүл', 'slug' => 'family'],
                ]
            ],
            [
                'name' => 'Видео',
                'slug' => 'video',
                'description' => 'Видео контент',
                'subcategories' => [
                    ['name' => 'Мэдээ', 'slug' => 'news-video'],
                    ['name' => 'Баримт', 'slug' => 'documentary'],
                    ['name' => 'Хөгжилтэй', 'slug' => 'fun-video'],
                ]
            ],
        ];

        $order = 1;
        foreach ($categories as $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'description' => $categoryData['description'],
                'is_active' => true,
                'order' => $order++,
                'parent_id' => null,
            ]);

            if (isset($categoryData['subcategories'])) {
                $subOrder = 1;
                foreach ($categoryData['subcategories'] as $subCat) {
                    Category::create([
                        'name' => $subCat['name'],
                        'slug' => $subCat['slug'],
                        'description' => $subCat['name'],
                        'is_active' => true,
                        'order' => $subOrder++,
                        'parent_id' => $category->id,
                    ]);
                }
            }
        }

        $this->command->info('BBC маягийн категориуд амжилттай үүслээ!');
    }
}
