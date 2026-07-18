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
            // Check if columns exist before adding them
            if (!Schema::hasColumn('shein_products', 'shein_item_id')) {
                $table->string('shein_item_id')->unique()->after('id');
            }
            if (!Schema::hasColumn('shein_products', 'name_ar')) {
                $table->string('name_ar')->after('shein_item_id');
            }
            if (!Schema::hasColumn('shein_products', 'name_en')) {
                $table->string('name_en')->after('name_ar');
            }
            if (!Schema::hasColumn('shein_products', 'description_ar')) {
                $table->text('description_ar')->nullable()->after('name_en');
            }
            if (!Schema::hasColumn('shein_products', 'description_en')) {
                $table->text('description_en')->nullable()->after('description_ar');
            }
            if (!Schema::hasColumn('shein_products', 'image')) {
                $table->string('image')->after('description_en');
            }
            if (!Schema::hasColumn('shein_products', 'images')) {
                $table->json('images')->nullable()->after('image');
            }
            if (!Schema::hasColumn('shein_products', 'original_price')) {
                $table->decimal('original_price', 10, 2)->after('images');
            }
            if (!Schema::hasColumn('shein_products', 'original_currency')) {
                $table->string('original_currency', 3)->default('USD')->after('original_price');
            }
            if (!Schema::hasColumn('shein_products', 'price_egp')) {
                $table->decimal('price_egp', 10, 2)->after('original_currency');
            }
            if (!Schema::hasColumn('shein_products', 'price_usd')) {
                $table->decimal('price_usd', 10, 2)->after('price_egp');
            }
            if (!Schema::hasColumn('shein_products', 'category_id')) {
                $table->foreignId('category_id')->constrained()->onDelete('cascade')->after('price_usd');
            }
            if (!Schema::hasColumn('shein_products', 'shein_url')) {
                $table->string('shein_url')->after('category_id');
            }
            if (!Schema::hasColumn('shein_products', 'shein_color')) {
                $table->string('shein_color')->nullable()->after('shein_url');
            }
            if (!Schema::hasColumn('shein_products', 'shein_color_image')) {
                $table->string('shein_color_image')->nullable()->after('shein_color');
            }
            if (!Schema::hasColumn('shein_products', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('shein_color_image');
            }
            if (!Schema::hasColumn('shein_products', 'in_stock')) {
                $table->boolean('in_stock')->default(true)->after('is_active');
            }
            if (!Schema::hasColumn('shein_products', 'stock_quantity')) {
                $table->integer('stock_quantity')->default(0)->after('in_stock');
            }
            if (!Schema::hasColumn('shein_products', 'attributes')) {
                $table->json('attributes')->nullable()->after('stock_quantity');
            }
            if (!Schema::hasColumn('shein_products', 'last_synced_at')) {
                $table->timestamp('last_synced_at')->nullable()->after('attributes');
            }
            
            // Add indexes if they don't exist
            if (!Schema::hasIndex('shein_products', ['category_id', 'is_active'])) {
                $table->index(['category_id', 'is_active']);
            }
            if (!Schema::hasIndex('shein_products', 'shein_item_id')) {
                $table->index('shein_item_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shein_products', function (Blueprint $table) {
            $table->dropColumn([
                'shein_item_id', 'name_ar', 'name_en', 'description_ar', 'description_en',
                'image', 'images', 'original_price', 'original_currency', 'price_egp', 'price_usd',
                'category_id', 'shein_url', 'shein_color', 'shein_color_image',
                'is_active', 'in_stock', 'stock_quantity', 'attributes', 'last_synced_at'
            ]);
        });
    }
};
