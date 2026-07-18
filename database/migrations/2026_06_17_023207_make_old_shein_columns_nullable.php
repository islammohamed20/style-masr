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
            // Make old columns nullable (skip those with foreign key constraints)
            $table->string('shein_category')->nullable()->change();
            $table->string('brand_name')->nullable()->change();
            $table->string('name')->nullable()->change();
            $table->text('description')->nullable()->change();
            $table->decimal('price', 10, 2)->nullable()->change();
            $table->decimal('sale_price', 10, 2)->nullable()->change();
            $table->string('currency')->nullable()->change();
            $table->string('main_image_url')->nullable()->change();
            $table->json('image_urls')->nullable()->change();
            $table->string('url')->nullable()->change();
            $table->json('variants_json')->nullable()->change();
            $table->json('attributes_json')->nullable()->change();
            $table->json('colors_json')->nullable()->change();
            $table->json('sizes_json')->nullable()->change();
            $table->json('color_images_json')->nullable()->change();
            $table->string('status')->nullable()->change();
            $table->text('import_notes')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shein_products', function (Blueprint $table) {
            // Revert to not nullable (optional)
            $table->string('shein_category')->nullable(false)->change();
        });
    }
};
