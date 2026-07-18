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
            $table->string('brand_name')->nullable()->after('shein_category');
            $table->foreignId('brand_id')->nullable()->after('brand_name')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('shein_products', function (Blueprint $table) {
            $table->dropForeign(['brand_id']);
            $table->dropColumn(['brand_name', 'brand_id']);
        });
    }
};
