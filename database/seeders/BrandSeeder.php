<?php
// ✅ تم تحديث BrandSeeder

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\SubCategory;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $subCategories = SubCategory::all();
        
        $brands = [
            // آبل
            ['sub_category' => 'آبل', 'name' => 'iPhone 13', 'is_popular' => true],
            ['sub_category' => 'آبل', 'name' => 'iPhone 14', 'is_popular' => true],
            ['sub_category' => 'آبل', 'name' => 'iPhone 15', 'is_popular' => true],
            ['sub_category' => 'آبل', 'name' => 'iPad', 'is_popular' => false],
            
            // سامسونج
            ['sub_category' => 'سامسونج', 'name' => 'Galaxy S22', 'is_popular' => true],
            ['sub_category' => 'سامسونج', 'name' => 'Galaxy S23', 'is_popular' => true],
            ['sub_category' => 'سامسونج', 'name' => 'Galaxy A系列', 'is_popular' => false],
            
            // شاومي
            ['sub_category' => 'شاومي', 'name' => 'Redmi Note 12', 'is_popular' => true],
            ['sub_category' => 'شاومي', 'name' => 'Poco X5', 'is_popular' => false],
            
            // ثلاجات
            ['sub_category' => 'ثلاجات', 'name' => 'LG', 'is_popular' => true],
            ['sub_category' => 'ثلاجات', 'name' => 'Samsung', 'is_popular' => true],
            ['sub_category' => 'ثلاجات', 'name' => 'Toshiba', 'is_popular' => false],
            
            // تلفزيونات
            ['sub_category' => 'تلفزيونات', 'name' => 'Sony', 'is_popular' => true],
            ['sub_category' => 'تلفزيونات', 'name' => 'LG', 'is_popular' => true],
            ['sub_category' => 'تلفزيونات', 'name' => 'TCL', 'is_popular' => false],
            
            // سيارات
            ['sub_category' => 'سيارات سيدان', 'name' => 'Toyota', 'is_popular' => true],
            ['sub_category' => 'سيارات سيدان', 'name' => 'Hyundai', 'is_popular' => true],
            ['sub_category' => 'سيارات سيدان', 'name' => 'Kia', 'is_popular' => false],
        ];

        foreach ($brands as $brand) {
            $subCategory = $subCategories->where('name', $brand['sub_category'])->first();
            
            if ($subCategory) {
                Brand::create([
                    'sub_category_id' => $subCategory->id,
                    'category_id' => $subCategory->category_id,
                    'name' => $brand['name'],
                    'is_active' => true,
                    'is_popular' => $brand['is_popular'],
                    'sort_order' => 1,
                ]);
            }
        }
    }
}