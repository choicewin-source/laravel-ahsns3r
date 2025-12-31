<?php
// ✅ تم تحديد AppServiceProvider بإضافة view composer

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // مشاركة التصنيفات مع جميع الصفحات
        view()->composer('*', function ($view) {
            $view->with('categories', Category::active()->ordered()->get());
        });

        // مشاركة الإعدادات العامة
        view()->composer('*', function ($view) {
            $view->with('settings', [
                'site_name' => Setting::getValue('site_name', 'أحسن سعر'),
                'ticker_text' => Setting::getValue('ticker_text', ''),
                'ticker_enabled' => Setting::getValue('ticker_enabled', true),
                'contact_phone' => Setting::getValue('contact_phone', ''),
                'telegram_username' => Setting::getValue('telegram_username', ''),
            ]);
        });

        // تعيين locale عربي
        app()->setLocale('ar');
        
        // تعيين اتجاه RTL
        \Blade::if('rtl', function () {
            return true;
        });
    }
}