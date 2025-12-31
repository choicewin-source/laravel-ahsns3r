<?php
// ✅ تحديث SettingSeeder - إزالة is_active

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // إعدادات عامة
            [
                'key' => 'site_name',
                'name' => 'اسم الموقع',
                'value' => 'أحسن سعر',
                'type' => 'text',
                'group' => 'general',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'site_description',
                'name' => 'وصف الموقع',
                'value' => 'منصة مقارنة الأسعار في غزة',
                'type' => 'textarea',
                'group' => 'general',
                'is_public' => true,
                'sort_order' => 2
            ],
            [
                'key' => 'contact_email',
                'name' => 'البريد الإلكتروني',
                'value' => 'info@ahsensar.com',
                'type' => 'text',
                'group' => 'general',
                'is_public' => true,
                'sort_order' => 3
            ],
            [
                'key' => 'contact_phone',
                'name' => 'رقم الهاتف',
                'value' => '0591234567',
                'type' => 'text',
                'group' => 'general',
                'is_public' => true,
                'sort_order' => 4
            ],
            [
                'key' => 'telegram_username',
                'name' => 'تليجرام',
                'value' => '@shady2013',
                'type' => 'text',
                'group' => 'general',
                'is_public' => true,
                'sort_order' => 5
            ],
            
            // إعدادات النظام
            [
                'key' => 'auto_approve_entries',
                'name' => 'الموافقة التلقائية على العروض',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'is_public' => false,
                'sort_order' => 1
            ],
            [
                'key' => 'allow_guest_entries',
                'name' => 'السماح للزوار بإضافة عروض',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'system',
                'is_public' => false,
                'sort_order' => 2
            ],
            
            // الشريط الإخباري
            [
                'key' => 'ticker_text',
                'name' => 'نص الشريط الإخباري',
                'value' => 'للتواصل والاستفسار والإعلان عبر تليجرام: @shady2013 - موقع أحسن سعر يرحب بكم!',
                'type' => 'textarea',
                'group' => 'ticker',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'ticker_enabled',
                'name' => 'تفعيل الشريط الإخباري',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'ticker',
                'is_public' => false,
                'sort_order' => 2
            ],
            
            // SEO
            [
                'key' => 'meta_description',
                'name' => 'وصف الموقع لمحركات البحث',
                'value' => 'أحسن سعر - منصة مقارنة الأسعار في قطاع غزة، قارن أسعار الجوالات، الأجهزة الكهربائية، العقارات، السيارات والمزيد',
                'type' => 'textarea',
                'group' => 'seo',
                'is_public' => false,
                'sort_order' => 1
            ],
            [
                'key' => 'meta_keywords',
                'name' => 'كلمات دلالية',
                'value' => 'أسعار, غزة, مقارنة, جوالات, كهربائيات, عقارات, سيارات, أحسن سعر',
                'type' => 'text',
                'group' => 'seo',
                'is_public' => false,
                'sort_order' => 2
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}