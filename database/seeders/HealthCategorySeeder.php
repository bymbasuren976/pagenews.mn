<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class HealthCategorySeeder extends Seeder
{
    public function run()
    {
        // Update or Create Health category
        $health = Category::updateOrCreate(
            ['slug' => 'health'],
            [
                'name' => 'Эрүүл мэнд',
                'description' => 'Эрүүл мэнд, эрүүл амьдралын хэв маяг',
                'is_active' => true,
                'order' => 10,
                'template' => 'health',
            ]
        );

        $this->command->info('Эрүүл мэнд ангилал шинэчлэгдлээ! ID: ' . $health->id);
    }
}
