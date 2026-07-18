<?php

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
        Schema::table('shein_products', function (Blueprint $table) {
            // تغيير نوع الحقول من string(255) إلى text لدعم الأسماء الطويلة
            $table->text('name_ar')->change();
            $table->text('name_en')->change();
            $table->text('shein_url')->change();
            $table->text('image')->nullable()->change();
            $table->text('shein_color_image')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shein_products', function (Blueprint $table) {
            // إعادة الحقول إلى string
            $table->string('name_ar')->change();
            $table->string('name_en')->change();
            $table->string('shein_url')->change();
            $table->string('image')->nullable()->change();
            $table->string('shein_color_image')->nullable()->change();
        });
    }
};
