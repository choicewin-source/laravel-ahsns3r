<?php
// ✅ تحديث هجرة product_entries - إزالة الحقول المكررة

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
        Schema::create('product_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained();
            $table->foreignId('shop_id')->nullable()->constrained()->onDelete('cascade');
            
            // ✅ الحقول الأساسية فقط
            $table->decimal('price', 10, 2);
            $table->foreignId('city_id')->constrained();
            
            // ❌ إزالة الحقول التي ستضاف في هجرة منفصلة
            // $table->enum('condition', ['new', 'used'])->default('new');
            // $table->string('contact_phone')->nullable();
            // $table->text('notes')->nullable();
            // $table->string('image')->nullable();
            
            // ✅ الحقول الأساسية التي يجب أن تبقى
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            
            // ❌ إزالة الحقول الإضافية
            // $table->boolean('is_featured')->default(false);
            // $table->timestamp('featured_until')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_entries');
    }
};