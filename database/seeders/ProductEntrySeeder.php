<?php
// ✅ Seeder لعروض الأسعار

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductEntry;
use App\Models\Product;
use App\Models\User;
use App\Models\Shop;
use App\Models\City;

class ProductEntrySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $users = User::all();
        $shops = Shop::all();
        $cities = City::all();
        
        foreach ($products as $product) {
            // إنشاء 2-4 عرض سعر لكل منتج
            $numEntries = rand(2, 4);
            
            for ($i = 0; $i < $numEntries; $i++) {
                $isShopEntry = rand(0, 1);
                $user = $users->random();
                $shop = $isShopEntry ? $shops->random() : null;
                $city = $cities->random();
                
                // توليد سعر واقعي بناء على نوع المنتج
                $basePrice = $this->getBasePrice($product->name);
                $price = $basePrice + rand(-100, 300);
                
                ProductEntry::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'shop_id' => $shop ? $shop->id : null,
                    'manual_shop_name' => $shop ? null : 'محل ' . $this->generateShopName(),
                    'city_id' => $city->id,
                    'price' => $price,
                    'condition' => rand(0, 1) ? 'new' : 'used',
                    'contact_phone' => '059' . rand(1000000, 9999999),
                    'notes' => $this->generateNotes(),
                    'status' => 'approved',
                    'is_featured' => $i === 0, // أول عرض لكل منتج مميز
                ]);
            }
        }
    }
    
    private function getBasePrice($productName)
    {
        if (str_contains($productName, 'آيفون') || str_contains($productName, 'جالاكسي')) {
            return rand(2000, 5000);
        } elseif (str_contains($productName, 'شاومي')) {
            return rand(800, 1500);
        } elseif (str_contains($productName, 'ثلاجة')) {
            return rand(3000, 6000);
        } elseif (str_contains($productName, 'سيارة')) {
            return rand(30000, 80000);
        } elseif (str_contains($productName, 'كنبة') || str_contains($productName, 'طاولة')) {
            return rand(1000, 3000);
        } else {
            return rand(500, 2000);
        }
    }
    
    private function generateShopName()
    {
        $names = ['الزعيم', 'العمدة', 'الذهبي', 'المتميز', 'الأفضل', 'الراقي'];
        return $names[array_rand($names)];
    }
    
    private function generateNotes()
    {
        $notes = [
            'المنتج جديد بالكامل مع ضمان',
            'شبه جديد واستخدام بسيط',
            'مع الكرتونة والاكسسوارات الأصلية',
            'السعر نهائي وغير قابل للتفاوض',
            'التوصيل متوفر لجميع مناطق غزة',
            'يوجد أكثر من قطعة بنفس السعر',
            'عرض لفترة محدودة',
        ];
        return rand(0, 1) ? $notes[array_rand($notes)] : null;
    }
}