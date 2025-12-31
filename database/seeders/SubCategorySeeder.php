<?php
// ✅ تم تحديث SubCategorySeeder

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        
        $subCategories = [
            // جوالات
            ['category' => 'جوالات وتابلت', 'name' => 'آبل', 'slug' => 'apple', 'icon' => 'fa-apple'],
            ['category' => 'جوالات وتابلت', 'name' => 'سامسونج', 'slug' => 'samsung', 'icon' => 'fa-mobile'],
            ['category' => 'جوالات وتابلت', 'name' => 'شاومي', 'slug' => 'xiaomi', 'icon' => 'fa-mobile'],
            ['category' => 'جوالات وتابلت', 'name' => 'هواوي', 'slug' => 'huawei', 'icon' => 'fa-mobile'],
            
            // أجهزة كهربائية
            ['category' => 'أجهزة كهربائية', 'name' => 'ثلاجات', 'slug' => 'refrigerators', 'icon' => 'fa-refrigerator'],
            ['category' => 'أجهزة كهربائية', 'name' => 'غسالات', 'slug' => 'washing-machines', 'icon' => 'fa-soap'],
            ['category' => 'أجهزة كهربائية', 'name' => 'تلفزيونات', 'slug' => 'tvs', 'icon' => 'fa-tv'],
            ['category' => 'أجهزة كهربائية', 'name' => 'مكيفات', 'slug' => 'ac', 'icon' => 'fa-wind'],
            
            // أثاث
            ['category' => 'أثاث ومفروشات', 'name' => 'كنبات', 'slug' => 'sofas', 'icon' => 'fa-couch'],
            ['category' => 'أثاث ومفروشات', 'name' => 'طاولات', 'slug' => 'tables', 'icon' => 'fa-table'],
            ['category' => 'أثاث ومفروشات', 'name' => 'أسرة', 'slug' => 'beds', 'icon' => 'fa-bed'],
            
            // سيارات
            ['category' => 'سيارات ودراجات', 'name' => 'سيارات سيدان', 'slug' => 'sedan', 'icon' => 'fa-car'],
            ['category' => 'سيارات ودراجات', 'name' => 'سيارات دفع رباعي', 'slug' => 'suv', 'icon' => 'fa-truck'],
            ['category' => 'سيارات ودراجات', 'name' => 'دراجات نارية', 'slug' => 'motorcycles', 'icon' => 'fa-motorcycle'],
        ];

        foreach ($subCategories as $subCat) {
            $category = $categories->where('name', $subCat['category'])->first();
            
            if ($category) {
                SubCategory::create([
                    'category_id' => $category->id,
                    'name' => $subCat['name'],
                    'slug' => $subCat['slug'],
                    'icon' => $subCat['icon'],
                    'is_active' => true,
                    'sort_order' => 1,
                ]);
            }
        }
    }
}