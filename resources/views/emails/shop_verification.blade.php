// views.emails.shop_verification.blade.php
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رمز تفعيل المتجر</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; margin-top: 40px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        
        <!-- الهيدر والشعار -->
        <tr>
            <td align="center" style="background-color: #1e293b; padding: 30px;">
                <!-- محاكاة للشعار باستخدام HTML/CSS ليظهر في كل الإيميلات -->
                <div style="display: inline-block; background-color: #e11d48; width: 40px; height: 40px; border-radius: 8px; vertical-align: middle; margin-left: 10px; line-height: 40px; color: #fff; font-size: 20px; font-weight: bold;">
                    🏷️
                </div>
                <span style="font-size: 24px; font-weight: 900; color: #ffffff; vertical-align: middle;">
                    أحسن <span style="color: #e11d48;">سعر</span>
                </span>
            </td>
        </tr>

        <!-- محتوى الرسالة -->
        <tr>
            <td style="padding: 40px 30px; text-align: center;">
                <h1 style="color: #1e293b; font-size: 22px; margin-bottom: 20px;">مرحباً بك شريكنا العزيز! 👋</h1>
                <p style="color: #64748b; font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
                    شكراً لانضمامك لمنصة "أحسن سعر". نحن سعداء جداً بوجودك معنا.<br>
                    لتفعيل حساب متجرك والبدء في نشر العروض للزبائن، يرجى استخدام رمز التحقق أدناه:
                </p>

                <!-- صندوق الكود -->
                <div style="background-color: #fff1f2; border: 2px dashed #e11d48; border-radius: 12px; padding: 20px; margin: 0 auto; display: inline-block; min-width: 200px;">
                    <span style="font-size: 32px; font-weight: bold; color: #e11d48; letter-spacing: 8px;">
                        {{ $code }}
                    </span>
                </div>

                <p style="color: #94a3b8; font-size: 14px; margin-top: 30px;">
                    هذا الرمز صالح لمدة 15 دقيقة.<br>
                    إذا لم تقم بإنشاء هذا الحساب، يرجى تجاهل هذه الرسالة.
                </p>
            </td>
        </tr>

        <!-- الفوتر -->
        <tr>
            <td align="center" style="background-color: #f8fafc; padding: 20px; border-top: 1px solid #e2e8f0; color: #94a3b8; font-size: 12px;">
                &copy; {{ date('Y') }} منصة أحسن سعر - قطاع غزة.<br>
                جميع الحقوق محفوظة.
            </td>
        </tr>
    </table>

    <div style="height: 40px;"></div>
</body>
</html>