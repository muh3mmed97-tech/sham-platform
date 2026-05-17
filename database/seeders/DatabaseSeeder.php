<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. تنظيف وتحديث الأقسام السبعة كاملة بالترتيب الصحيح
        $categoriesData = [
            ['name' => 'مفروشات', 'slug' => 'furniture'],
            ['name' => 'إلكترونيات', 'slug' => 'electronics'],
            ['name' => 'أزياء', 'slug' => 'fashion'],
            ['name' => 'مستلزمات منزل', 'slug' => 'home-appliances'],
            ['name' => 'رجالي', 'slug' => 'mens-clothing'],
            ['name' => 'نسائي', 'slug' => 'womens-clothing'],
            ['name' => 'مستحضرات تجميل وعناية شخصية', 'slug' => 'cosmetics-and-care'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']], 
                ['name' => $cat['name']]
            );
        }

        // 2. ضخ منتج السماعات الحقيقي وربطه بقسم الإلكترونيات
        Product::updateOrCreate(
            ['slug' => 'wireless-headphones'],
            [
                'name' => 'سماعات رأس لاسلكية',
                'description' => 'صوت محيطي عالي الدقة، بطارية تدوم طويلاً، تدعم الشحن السريع.',
                'price' => 650000,
                'category_id' => $categories['electronics']->id,
            ]
        );
    }
}