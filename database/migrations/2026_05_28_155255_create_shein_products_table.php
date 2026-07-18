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
        Schema::create('shein_products', function (Blueprint $table) {
            $table->id();
            $table->string('shein_id')->unique();
            $table->string('shein_category')->index();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('currency', 10)->default('USD');
            $table->string('main_image_url')->nullable();
            $table->json('image_urls')->nullable();
            $table->string('url')->nullable();
            $table->json('variants_json')->nullable();
            $table->json('attributes_json')->nullable();
            $table->string('status')->default('pending'); // pending, selected, imported, skipped
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->text('import_notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shein_products');
    }
};
