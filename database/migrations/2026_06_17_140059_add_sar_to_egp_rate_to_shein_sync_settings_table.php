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
            $table->decimal('sar_to_egp_rate', 10, 2)->default(13.0)->after('gbp_to_egp_rate');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shein_sync_settings', function (Blueprint $table) {
            $table->dropColumn('sar_to_egp_rate');
        });
    }
};
