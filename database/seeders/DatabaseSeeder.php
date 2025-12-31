<?php
// ✅ تم تحديث DatabaseSeeder لتعطيل القيود المؤقتة

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // تعطيل فحص المفاتيح الخارجية مؤقتاً
        Schema::disableForeignKeyConstraints();
        
        // تنظيف الجداول بالترتيب الصحيح
        DB::table('product_entries')->truncate();
        DB::table('products')->truncate();
        DB::table('brands')->truncate();
        DB::table('sub_categories')->truncate();
        DB::table('categories')->truncate();
        DB::table('shops')->truncate();
        DB::table('users')->truncate();
        DB::table('cities')->truncate();
        DB::table('settings')->truncate();

        // إعادة تفعيل فحص المفاتيح
        Schema::enableForeignKeyConstraints();

        // تشغيل Seeders بالترتيب الصحيح
        $this->call([
            CategorySeeder::class,
            SubCategorySeeder::class,
            BrandSeeder::class,
            CitySeeder::class,
            SettingSeeder::class,
            UserSeeder::class,
            ShopSeeder::class,
            ProductSeeder::class,
            ProductEntrySeeder::class,
        ]);
    }
}