<?php
// ✅ هذا الملف جيد ولا يحتاج تعديل

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_entries', function (Blueprint $table) {
            // اسم المحل الذي يكتبه الزبون يدوياً
            $table->string('manual_shop_name')->nullable()->after('shop_id');
        });
    }

    public function down(): void
    {
        Schema::table('product_entries', function (Blueprint $table) {
            $table->dropColumn('manual_shop_name');
        });
    }
};