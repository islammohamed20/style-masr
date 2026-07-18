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
        Schema::create('shein_sync_settings', function (Blueprint $table) {
            $table->id();
            $table->string('base_currency', 3)->default('USD');
            $table->decimal('usd_to_egp_rate', 10, 4)->default(48.5000);
            $table->decimal('eur_to_egp_rate', 10, 4)->default(52.5000);
            $table->decimal('gbp_to_egp_rate', 10, 4)->default(61.5000);
            $table->decimal('markup_percentage', 5, 2)->default(20.00);
            $table->boolean('auto_sync')->default(false);
            $table->integer('sync_interval_hours')->default(24);
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shein_sync_settings');
    }
};
