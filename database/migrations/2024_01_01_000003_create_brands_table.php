<?php
// ✅ تحديث هجرة brands بإضافة الحقول الناقصة

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sub_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade'); // ✅ أضفنا هذا
            
            $table->string('name');
            $table->string('logo')->nullable();
            $table->text('description')->nullable(); // ✅ أضفنا هذا
            
            $table->boolean('is_active')->default(true); // ✅ أضفنا هذا
            $table->boolean('is_popular')->default(false); // ✅ أضفنا هذا
            $table->integer('sort_order')->default(0); // ✅ أضفنا هذا
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};