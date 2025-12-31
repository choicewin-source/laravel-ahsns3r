<?php
// ✅ Seeder للمدن

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'غزة', 'slug' => 'gaza', 'is_active' => true, 'sort_order' => 1],
            ['name' => 'خانيونس', 'slug' => 'khan-younis', 'is_active' => true, 'sort_order' => 2],
            ['name' => 'رفح', 'slug' => 'rafah', 'is_active' => true, 'sort_order' => 3],
            ['name' => 'دير البلح', 'slug' => 'deir-al-balah', 'is_active' => true, 'sort_order' => 4],
            ['name' => 'النصيرات', 'slug' => 'al-nuseirat', 'is_active' => true, 'sort_order' => 5],
            ['name' => 'المغازي', 'slug' => 'al-maghazi', 'is_active' => true, 'sort_order' => 6],
            ['name' => 'جباليا', 'slug' => 'jabalia', 'is_active' => true, 'sort_order' => 7],
            ['name' => 'بيت لاهيا', 'slug' => 'beit-lahia', 'is_active' => true, 'sort_order' => 8],
            ['name' => 'بيت حانون', 'slug' => 'beit-hanoun', 'is_active' => true, 'sort_order' => 9],
        ];

        foreach ($cities as $city) {
            City::create($city);
        }
    }
}