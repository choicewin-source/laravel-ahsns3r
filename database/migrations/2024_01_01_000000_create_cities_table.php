<?php
// ✅ تحديث هجرة cities بإضافة الحقول الناقصة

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
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // ✅ أضفنا هذا
            $table->boolean('is_active')->default(true); // ✅ أضفنا هذا
            $table->integer('sort_order')->default(0); // ✅ أضفنا هذا
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};