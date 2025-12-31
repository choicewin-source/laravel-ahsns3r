<?php
// ✅ Seeder للمستخدمين

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء مدير النظام
        User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@ahsensar.com',
            'password' => Hash::make('password123'),
            'phone' => '0591234567',
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // إنشاء مستخدمين عاديين
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "مستخدم $i",
                'email' => "user$i@example.com",
                'password' => Hash::make('password123'),
                'phone' => '059' . rand(1000000, 9999999),
                'role' => 'user',
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
        }

        // إنشاء أصحاب متاجر
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "صاحب متجر $i",
                'email' => "shop$i@example.com",
                'password' => Hash::make('password123'),
                'phone' => '059' . rand(2000000, 2999999),
                'role' => 'shop',
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
        }
    }
}