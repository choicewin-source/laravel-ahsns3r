<?php
// ✅ Seeder للإعدادات الافتراضية

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DefaultSettingsSeeder extends Seeder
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
            ],
            [
                'key' => 'site_description',
                'name' => 'وصف الموقع',
                'value' => 'منصة مقارنة الأسعار في غزة',
                'type' => 'textarea',
                'group' => 'general',
                'is_public' => true,
            ],
            [
                'key' => 'site_logo',
                'name' => 'شعار الموقع',
                'value' => '',
                'type' => 'image',
                'group' => 'general',
                'is_public' => true,
            ],
            
            // إعدادات التواصل
            [
                'key' => 'contact_email',
                'name' => 'البريد الإلكتروني للتواصل',
                'value' => 'info@ahsensar.com',
                'type' => 'text',
                'group' => 'contact',
                'is_public' => true,
            ],
            [
                'key' => 'contact_phone',
                'name' => 'رقم الهاتف للتواصل',
                'value' => '0590000000',
                'type' => 'text',
                'group' => 'contact',
                'is_public' => true,
            ],
            [
                'key' => 'telegram_username',
                'name' => 'اسم المستخدم في تليجرام',
                'value' => '@shady2013',
                'type' => 'text',
                'group' => 'contact',
                'is_public' => true,
            ],
            
            // إعدادات النظام
            [
                'key' => 'auto_approve_entries',
                'name' => 'الموافقة التلقائية على العروض',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'is_public' => false,
            ],
            [
                'key' => 'allow_guest_entries',
                'name' => 'السماح للزوار بإضافة عروض',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'system',
                'is_public' => false,
            ],
            [
                'key' => 'max_images_per_entry',
                'name' => 'أقصى عدد صور لكل عرض',
                'value' => '3',
                'type' => 'number',
                'group' => 'system',
                'is_public' => false,
            ],
            
            // الشريط الإخباري
            [
                'key' => 'ticker_text',
                'name' => 'نص الشريط الإخباري',
                'value' => 'للتواصل والاستفسار والإعلان عبر تليجرام: @shady2013 - موقع أحسن سعر يرحب بكم!',
                'type' => 'textarea',
                'group' => 'ticker',
                'is_public' => true,
            ],
            [
                'key' => 'ticker_enabled',
                'name' => 'تفعيل الشريط الإخباري',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'ticker',
                'is_public' => false,
            ],
            
            // إعدادات SEO
            [
                'key' => 'meta_description',
                'name' => 'وصف الموقع لمحركات البحث',
                'value' => 'أحسن سعر - منصة مقارنة الأسعار في قطاع غزة، قارن أسعار الجوالات، الأجهزة الكهربائية، العقارات، السيارات والمزيد',
                'type' => 'textarea',
                'group' => 'seo',
                'is_public' => false,
            ],
            [
                'key' => 'meta_keywords',
                'name' => 'كلمات دلالية',
                'value' => 'أسعار, غزة, مقارنة, جوالات, كهربائيات, عقارات, سيارات',
                'type' => 'text',
                'group' => 'seo',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}