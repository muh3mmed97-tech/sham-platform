<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * زرع الأقسام الثمانية الكاملة للمنصة بناءً على طلبك الصريح
     */
    public function run(): void
    {
        // 1. التحقق من حساب الأدمن منعاً للتكرار وحماية الداتابيز
        $userExists = DB::table('users')->where('email', 'admin@sham.com')->exists();

        if (!$userExists) {
            User::create([
                'name' => 'MOHAMMAD',
                'email' => 'admin@sham.com',
                'password' => Hash::make('12345678'),
                'balance' => 0,
            ]);
        }

        // 2. تصفير الأقسام القديمة تماماً لإعادة بنائها نظيفة وبدون تداخل
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('categories')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 3. زرع كافة الأقسام الثمانية بالملي 🌟
        Category::create(['name' => 'عام', 'slug' => 'general']);
        Category::create(['name' => 'إلكترونيات', 'slug' => 'electronics']);
        Category::create(['name' => 'رجالي', 'slug' => 'men']);
        Category::create(['name' => 'نسائي', 'slug' => 'women']);
        Category::create(['name' => 'أطفال', 'slug' => 'kids']);
        Category::create(['name' => 'مفروشات', 'slug' => 'furniture']);
        Category::create(['name' => 'تجميل وعناية بالبشرة', 'slug' => 'beauty-care']);
        Category::create(['name' => 'ماركت', 'slug' => 'market']);
    }
}