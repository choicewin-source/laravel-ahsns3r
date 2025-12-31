<?php
// ✅ تحديث هجرة shops بإضافة الحقول الناقصة

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('city_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable(); // ✅ أضفنا هذا
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->string('working_hours')->nullable(); // ✅ أضفنا هذا
            $table->string('location_link')->nullable(); // ✅ أضفنا هذا
            $table->string('logo')->nullable();
            $table->string('cover')->nullable(); // ✅ أضفنا هذا
            
            // ✅✅ تمت إضافة الأعمدة الناقصة هنا
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_active')->default(true); // ✅ أضفنا هذا
            $table->boolean('is_featured')->default(false); // ✅ أضفنا هذا
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};