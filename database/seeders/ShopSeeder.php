<?php
// ✅ Seeder للمتاجر

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shop;
use App\Models\User;
use App\Models\City;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'shop')->get();
        $cities = City::all();
        
        $shops = [
            [
                'name' => 'متجر التقنية الذكية',
                'description' => 'أفضل متجر للأجهزة الإلكترونية والجوالات في غزة',
                'phone' => '0597654321',
            ],
            [
                'name' => 'الأمل للأثاث',
                'description' => 'أثاث ومفروشات بجودة عالية وأسعار مناسبة',
                'phone' => '0598765432',
            ],
            [
                'name' => 'سوق السيارات',
                'description' => 'متجر متخصص في بيع وشراء السيارات المستعملة',
                'phone' => '0599876543',
            ],
        ];

        foreach ($shops as $index => $shopData) {
            if (isset($users[$index])) {
                Shop::create([
                    'user_id' => $users[$index]->id,
                    'city_id' => $cities->random()->id,
                    'name' => $shopData['name'],
                    'slug' => Str::slug($shopData['name']) . '-' . rand(100, 999),
                    'phone' => $shopData['phone'],
                    'description' => $shopData['description'],
                    'address' => 'عنوان المتجر ' . ($index + 1),
                    'is_approved' => true,
                    'is_verified' => $index === 0, // أول متجر فقط موثق
                    'is_active' => true,
                    'is_featured' => $index === 0, // أول متجر فقط مميز
                ]);
            }
        }
    }
}