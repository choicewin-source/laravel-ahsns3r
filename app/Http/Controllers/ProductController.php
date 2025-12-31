<?php
// ✅ تحديث ProductController للعمل مع النماذج المحدثة

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductEntry;
use App\Models\City;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function createNew()
    {
        $categories = Category::active()->with('activeSubCategories.brands')->ordered()->get();
        $cities = City::active()->ordered()->get();
        
        return view('products.create', compact('categories', 'cities'));
    }

    public function storeNew(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'price' => 'required|numeric|min:1|max:999999',
            'city_id' => 'required|exists:cities,id',
            'manual_shop_name' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'contact_phone' => 'nullable|string|max:20|regex:/^[0-9]+$/',
            'condition' => 'required|in:new,used',
            'notes' => 'nullable|string|max:1000',
        ]);

        // تحديد حالة العرض بناء على إعدادات النظام
        $autoApprove = \App\Models\Setting::getValue('auto_approve_entries', false);
        $status = $autoApprove ? 'approved' : 'pending';

        $user = Auth::user();
        $isShopOwner = ($user && $user->isShopOwner() && $user->hasShop());

        // رفع الصورة إذا وجدت
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('entries', 'public');
        }

        // إنشاء العرض الجديد
        ProductEntry::create([
            'product_id' => $validated['product_id'],
            'user_id' => $user ? $user->id : null,
            'shop_id' => $isShopOwner ? $user->shop->id : null,
            'manual_shop_name' => $isShopOwner ? null : $validated['manual_shop_name'],
            'city_id' => $validated['city_id'],
            'price' => $validated['price'],
            'condition' => $validated['condition'],
            'notes' => $validated['notes'],
            'contact_phone' => $validated['contact_phone'],
            'image' => $imagePath,
            'status' => $status,
        ]);

        $product = Product::find($validated['product_id']);
        
        return redirect()
            ->route('product.show', $product->id)
            ->with('success', $status === 'approved' 
                ? 'تم نشر السعر بنجاح!' 
                : 'تم إرسال السعر بنجاح، وهو قيد المراجعة من قبل الإدارة.');
    }

    // === دوال AJAX ===
    public function ajaxSubCategories($categoryId)
    {
        $subCategories = SubCategory::where('category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);
        
        return response()->json($subCategories);
    }

    public function ajaxBrands($subCategoryId)
    {
        $brands = Brand::where('sub_category_id', $subCategoryId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);
        
        return response()->json($brands);
    }

    public function ajaxProducts($brandId)
    {
        $products = Product::where('brand_id', $brandId)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name']);
        
        return response()->json($products);
    }

    // === دوال العرض ===
    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        $subCategories = $category->activeSubCategories()
            ->withCount(['products' => function($q) {
                $q->where('is_active', true);
            }])
            ->ordered()
            ->get();

        $products = Product::whereHas('brand.subCategory', function($q) use ($category) {
                $q->where('category_id', $category->id)
                  ->where('is_active', true);
            })
            ->where('is_active', true)
            ->with(['brand', 'cheapestEntry'])
            ->withCount(['activeEntries'])
            ->orderBy('sort_order')
            ->paginate(24);
        
        return view('products.category', compact('category', 'subCategories', 'products'));
    }

    public function show($id)
    {
        $product = Product::with([
                'brand' => function($q) {
                    $q->select('id', 'name', 'logo');
                },
                'brand.subCategory' => function($q) {
                    $q->select('id', 'name', 'category_id');
                },
                'brand.subCategory.category' => function($q) {
                    $q->select('id', 'name', 'slug');
                }
            ])
            ->where('is_active', true)
            ->findOrFail($id);

        // الحصول على العروض المعتمدة مع العلاقات
        $entries = $product->activeEntries()
            ->with([
                'shop' => function($q) {
                    $q->select('id', 'name', 'logo', 'is_verified');
                },
                'user' => function($q) {
                    $q->select('id', 'name');
                },
                'city' => function($q) {
                    $q->select('id', 'name');
                }
            ])
            ->orderBy('price', 'asc')
            ->get();

        $cities = City::active()->ordered()->get();
        
        return view('products.show', compact('product', 'entries', 'cities'));
    }

    // بحث المنتجات
    public function search(Request $request)
    {
        $search = $request->get('q');
        $cityId = $request->get('city_id');
        
        $products = Product::where('is_active', true)
            ->when($search, function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('brand', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            })
            ->when($cityId, function($q) use ($cityId) {
                $q->whereHas('activeEntries', function($q) use ($cityId) {
                    $q->where('city_id', $cityId);
                });
            })
            ->with(['brand', 'cheapestEntry'])
            ->withCount(['activeEntries'])
            ->orderBy('created_at', 'desc')
            ->paginate(24);
        
        $cities = City::active()->ordered()->get();
        
        return view('products.search', compact('products', 'search', 'cities'));
    }
}