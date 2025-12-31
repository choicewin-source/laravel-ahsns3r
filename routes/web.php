<?php
// ✅ تحديث routes للعمل مع الوظائف الجديدة

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. الصفحات العامة (تصفح الموقع)
// ==========================================

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');

// تصفح الأقسام والمنتجات
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('category.show');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/search', [ProductController::class, 'search'])->name('product.search');

// دليل المتاجر
Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');
Route::get('/shop/{slug}', [ShopController::class, 'show'])->name('shop.show');

// ==========================================
// 2. العمليات المتاحة للجميع
// ==========================================

// إضافة سعر جديد
Route::get('/add-price', [ProductController::class, 'createNew'])->name('product.create');
Route::post('/add-price', [ProductController::class, 'storeNew'])->name('product.store');

// تسجيل متجر جديد
Route::get('/register-shop', [ShopController::class, 'create'])->name('shops.create');
Route::post('/register-shop', [ShopController::class, 'store'])->name('shops.store');

// روابط AJAX
Route::get('/ajax/subcategories/{categoryId}', [ProductController::class, 'ajaxSubCategories']);
Route::get('/ajax/brands/{subCategoryId}', [ProductController::class, 'ajaxBrands']);
Route::get('/ajax/products/{brandId}', [ProductController::class, 'ajaxProducts']);

// ==========================================
// 3. المنطقة المحمية (تتطلب تسجيل دخول)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // إدارة الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // لوحة التحكم
    Route::get('/dashboard', function () {
        return redirect()->route('home');
    })->name('dashboard');
});

// ==========================================
// 4. توثيق البريد الإلكتروني (Shop Verification)
// ==========================================
Route::get('/verify-shop', function () {
    return view('auth.verify-shop');
})->middleware(['auth'])->name('verification.notice');

Route::get('/verify-email/{id}/{hash}', function (\Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('home')->with('success', 'تم تفعيل بريدك الإلكتروني بنجاح!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (\Illuminate\Http\Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'تم إرسال رابط التفعيل إلى بريدك الإلكتروني!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ==========================================
// 5. ملفات التوثيق (Auth)
// ==========================================
require __DIR__.'/auth.php';

// ==========================================
// 6. ملفات Filament (لوحة التحكم)
// ==========================================
Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return redirect('/admin/dashboard');
    });
});