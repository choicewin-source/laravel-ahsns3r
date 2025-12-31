<?php
// ✅ تحديث هجرة إضافة التفاصيل لـ product_entries مع التحقق من الوجود

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_entries', function (Blueprint $table) {
            // ✅ التحقق من وجود الحقول قبل إضافتها
            if (!Schema::hasColumn('product_entries', 'image')) {
                $table->string('image')->nullable()->after('price');
            }
            
            if (!Schema::hasColumn('product_entries', 'contact_phone')) {
                $table->string('contact_phone')->nullable()->after('price');
            }
            
            if (!Schema::hasColumn('product_entries', 'condition')) {
                $table->enum('condition', ['new', 'used'])->default('new')->after('city_id');
            }
            
            if (!Schema::hasColumn('product_entries', 'notes')) {
                $table->text('notes')->nullable()->after('condition');
            }
            
            if (!Schema::hasColumn('product_entries', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            
            if (!Schema::hasColumn('product_entries', 'featured_until')) {
                $table->timestamp('featured_until')->nullable()->after('is_featured');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_entries', function (Blueprint $table) {
            $table->dropColumn([
                'image', 
                'contact_phone', 
                'condition', 
                'notes',
                'is_featured',
                'featured_until'
            ]);
        });
    }
};