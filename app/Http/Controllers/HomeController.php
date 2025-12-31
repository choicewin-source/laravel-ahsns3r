<?php
// ✅ تحديث HomeController مع إصلاح الاستعلامات

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ProductEntry;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        // جلب التصنيفات النشطة
        $categories = Category::active()
            ->withCount(['activeSubCategories', 'products'])
            ->ordered()
            ->get();

        // ✅ إصلاح: استعلام مبسط
        $latestEntries = ProductEntry::with([
                'product:id,name,image,brand_id',
                'product.brand:id,name',
                'shop:id,name,logo',
                'city:id,name',
            ])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->take(12)
            ->get();

        // ✅ إصلاح: استعلام المنتجات المميزة
        $featuredProducts = Product::with([
                'brand:id,name',
                'brand.subCategory.category:id,name',
                'cheapestEntry:id,product_id,price'
            ])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->withCount(['activeEntries'])
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        // جلب الإعدادات
        $settings = [
            'ticker_text' => Setting::getValue('ticker_text', 'للتواصل والاستفسار والإعلان عبر تليجرام: @shady2013 - موقع أحسن سعر يرحب بكم!'),
            'ticker_enabled' => Setting::getValue('ticker_enabled', true),
            'site_name' => Setting::getValue('site_name', 'أحسن سعر'),
            'site_description' => Setting::getValue('site_description', 'منصة مقارنة الأسعار في غزة'),
        ];

        return view('home', compact('categories', 'latestEntries', 'featuredProducts', 'settings'));
    }
}