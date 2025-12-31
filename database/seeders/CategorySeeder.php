<?php
// ✅ تم تحديث CategorySeeder بدون truncate

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // لا نحتاج truncate هنا لأن DatabaseSeeder قام به
        
        $categories = [
            [
                'name' => 'جوالات وتابلت',
                'slug' => 'mobiles',
                'icon' => 'fa-mobile-screen',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'أجهزة كهربائية',
                'slug' => 'electronics',
                'icon' => 'fa-tv',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'أثاث ومفروشات',
                'slug' => 'furniture',
                'icon' => 'fa-couch',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'عقارات',
                'slug' => 'real-estate',
                'icon' => 'fa-house',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'سيارات ودراجات',
                'slug' => 'vehicles',
                'icon' => 'fa-car',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'كهرباء شمسية',
                'slug' => 'solar-energy',
                'icon' => 'fa-solar-panel',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'خيام ومخيمات',
                'slug' => 'tents',
                'icon' => 'fa-campground',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'ملابس وأحذية',
                'slug' => 'clothing',
                'icon' => 'fa-shirt',
                'is_active' => true,
                'sort_order' => 8
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}