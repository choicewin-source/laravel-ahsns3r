<?php
// ✅ Seeder للمنتجات

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $brands = Brand::all();
        
        $products = [
            // جوالات
            ['name' => 'آيفون 13 برو', 'description' => 'جوال آيفون 13 برو بشاشة 6.1 بوصة'],
            ['name' => 'آيفون 14', 'description' => 'جوال آيفون 14 بشاشة 6.1 بوصة'],
            ['name' => 'سامسونج جالاكسي S22', 'description' => 'جوال سامسونج بشاشة 6.1 بوصة'],
            ['name' => 'سامسونج جالاكسي S23', 'description' => 'جوال سامسونج بشاشة 6.2 بوصة'],
            ['name' => 'شاومي ريدمي نوت 12', 'description' => 'جوال شاومي بشاشة 6.67 بوصة'],
            
            // أجهزة كهربائية
            ['name' => 'ثلاجة LG 20 قدم', 'description' => 'ثلاجة LG سعة 20 قدم'],
            ['name' => 'غسالة سامسونج 10 كجم', 'description' => 'غسالة أوتوماتيك سعة 10 كجم'],
            ['name' => 'تلفزيون سوني 55 بوصة', 'description' => 'تلفزيون سوني ذكي 4K'],
            ['name' => 'مكيف سبليت 2 طن', 'description' => 'مكيف سبليت بارد ساخن 2 طن'],
            
            // سيارات
            ['name' => 'هيونداي اكسنت 2018', 'description' => 'سيارة هيونداي اكسنت موديل 2018'],
            ['name' => 'تويوتا كورولا 2020', 'description' => 'سيارة تويوتا كورولا موديل 2020'],
            
            // أثاث
            ['name' => 'كنبة 3 مقاعد', 'description' => 'كنبة جلود 3 مقاعد'],
            ['name' => 'طاولة طعام 6 كراسي', 'description' => 'طاولة طعام خشب مع 6 كراسي'],
        ];

        foreach ($products as $index => $productData) {
            $brand = $brands->random();
            
            Product::create([
                'name' => $productData['name'],
                'description' => $productData['description'],
                'brand_id' => $brand->id,
                'category_id' => $brand->subCategory->category_id,
                'sub_category_id' => $brand->sub_category_id,
                'model' => 'MODEL-' . rand(1000, 9999),
                'specifications' => json_encode(['color' => 'أسود', 'storage' => '128GB']),
                'is_active' => true,
                'is_featured' => $index < 5, // أول 5 منتجات مميزة
                'sort_order' => $index + 1,
            ]);
        }
    }
}