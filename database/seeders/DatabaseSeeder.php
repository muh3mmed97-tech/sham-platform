<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // تعطيل فحص العلاقات وتنظيف الجدول تماماً لمنع التكرار
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // زرع الأقسام الـ 13 الجديدة والمحدثة بالملي مع أيقوناتها الفخمة 🌟
        $categories = [
            ['name' => 'اطفال', 'icon' => 'fas fa-child', 'slug' => 'children'],
            ['name' => 'النساء', 'icon' => 'fas fa-female', 'slug' => 'women'],
            ['name' => 'الرجال', 'icon' => 'fas fa-male', 'slug' => 'men'],
            ['name' => 'مستحضرات التجميل', 'icon' => 'fas fa-magic', 'slug' => 'cosmetics'],
            ['name' => 'المنزل', 'icon' => 'fas fa-home', 'slug' => 'home'],
            ['name' => 'الكترونيات', 'icon' => 'fas fa-laptop', 'slug' => 'electronics'],
            ['name' => 'أجهزة كهربائية', 'icon' => 'fas fa-plug', 'slug' => 'appliances'],
            ['name' => 'سوبر ماركت', 'icon' => 'fas fa-shopping-basket', 'slug' => 'supermarket'],
            ['name' => 'عروض 🛍️', 'icon' => 'fas fa-percentage', 'slug' => 'offers'],
            ['name' => 'الموضة', 'icon' => 'fas fa-tshirt', 'slug' => 'fashion'],
            ['name' => 'عروض خاطفة', 'icon' => 'fas fa-bolt', 'slug' => 'flash-deals'],
            ['name' => 'جديد', 'icon' => 'fas fa-star', 'slug' => 'new-products'],
            ['name' => 'الأكثر مبيعاً', 'icon' => 'fas fa-fire', 'slug' => 'best-sellers'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}