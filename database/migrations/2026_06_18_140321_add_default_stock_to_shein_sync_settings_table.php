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
        Schema::table('shein_sync_settings', function (Blueprint $table) {
            $table->integer('default_stock')->default(100)->after('markup_percentage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shein_sync_settings', function (Blueprint $table) {
            $table->dropColumn('default_stock');
        });
    }
};
