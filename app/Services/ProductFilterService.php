<?php

namespace App\Services;

use App\Models\ProductEntry;
use Illuminate\Http\Request;

class ProductFilterService
{
    public function filter(Request $request, $productId = null)
    {
        // 1. نبدأ الاستعلام الأساسي (نجيب العروض المعتمدة فقط)
        $query = ProductEntry::query()
                    ->where('status', 'approved')
                    ->with(['shop', 'user', 'city']); // جلب العلاقات لتجنب بطء الموقع (Eager Loading)

        // 2. إذا كنا في صفحة منتج معين (آيفون 13 مثلاً)، بنجيب أسعاره بس
        if ($productId) {
            $query->where('product_id', $productId);
        }

        // 3. فلترة حسب المدينة (إذا الزبون اختار مدينة)
        if ($request->has('city_id') && $request->city_id != null) {
            $query->where('city_id', $request->city_id);
        }

        // 4. فلترة حسب الحالة (جديد / مستعمل)
        if ($request->has('condition') && $request->condition != null) {
            $query->where('condition', $request->condition);
        }

        // 5. البحث بالكلمات (في الملاحظات مثلاً)
        if ($request->has('q') && $request->q != null) {
            $query->where('notes', 'like', '%' . $request->q . '%');
        }

        // 6. الترتيب (أهم شي لشادي: السعر الأرخص)
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc'); // الأرخص
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc'); // الأغلى
                    break;
                case 'newest':
                    $query->latest(); // الأحدث
                    break;
                default:
                    $query->orderBy('price', 'asc');
            }
        } else {
            // الترتيب الافتراضي: الأرخص أولاً (طلب الزبون)
            $query->orderBy('price', 'asc');
        }

        return $query;
    }
}