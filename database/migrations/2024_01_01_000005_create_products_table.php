<?php
// ✅ تحديث هجرة products بإضافة الحقول الناقصة

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            // العلاقات
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('sub_category_id')->nullable()->constrained()->onDelete('set null');
            
            // البيانات الأساسية
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('model')->nullable(); // ✅ أضفنا هذا
            
            // المواصفات
            $table->json('specifications')->nullable(); // ✅ أضفنا هذا
            
            // الصور
            $table->string('image')->nullable();
            $table->json('gallery')->nullable(); // ✅ أضفنا هذا
            
            // الإعدادات
            $table->boolean('is_active')->default(true); // ✅ أضفنا هذا
            $table->boolean('is_featured')->default(false); // ✅ أضفنا هذا
            $table->integer('sort_order')->default(0); // ✅ أضفنا هذا
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};