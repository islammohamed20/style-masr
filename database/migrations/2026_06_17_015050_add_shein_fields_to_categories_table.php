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
            $table->enum('shein_fetch_method', ['none', 'api', 'scraping'])->default('none')->after('is_featured');
            $table->text('shein_url')->nullable()->after('shein_fetch_method');
            $table->boolean('use_scraping')->default(false)->after('shein_url');
            $table->string('shein_category_id')->nullable()->after('use_scraping');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['shein_fetch_method', 'shein_url', 'use_scraping', 'shein_category_id']);
        });
    }
};
