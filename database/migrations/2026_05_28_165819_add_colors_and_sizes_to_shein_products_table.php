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
            $table->json('colors_json')->nullable()->after('attributes_json');
            $table->json('sizes_json')->nullable()->after('colors_json');
            $table->json('color_images_json')->nullable()->after('sizes_json');
        });
    }

    public function down(): void
    {
        Schema::table('shein_products', function (Blueprint $table) {
            $table->dropColumn(['colors_json', 'sizes_json', 'color_images_json']);
        });
    }
};
