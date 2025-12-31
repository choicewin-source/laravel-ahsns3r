<?php
// ✅ تحديث هجرة users - إزالة الحقول المكررة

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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // ✅ الحقول الإضافية الأساسية فقط
            $table->string('phone')->nullable();
            $table->string('role')->default('user'); // admin, shop, user
            $table->string('verification_code')->nullable();
            
            // ❌ تم إزالة avatar و is_active لأنها ستضاف في الهجرة المنفصلة
            // $table->string('avatar')->nullable();
            // $table->boolean('is_active')->default(true);
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};