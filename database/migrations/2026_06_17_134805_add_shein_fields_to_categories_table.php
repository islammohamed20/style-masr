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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('shein_category_url')->nullable()->after('shein_fetch_method');
            $table->integer('shein_max_products')->default(20)->after('shein_category_url');
            $table->boolean('show_in_homepage')->default(false)->after('shein_max_products');
            $table->enum('homepage_section', ['new_arrivals', 'trending', 'both'])->default('new_arrivals')->after('show_in_homepage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['shein_category_url', 'shein_max_products', 'show_in_homepage', 'homepage_section']);
        });
    }
};
