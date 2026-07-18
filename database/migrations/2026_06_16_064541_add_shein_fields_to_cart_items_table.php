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
        Schema::table('cart_items', function (Blueprint $table) {
            $table->boolean('is_shein')->default(false)->after('subtotal');
            $table->string('shein_item_id')->nullable()->after('is_shein');
            $table->string('shein_name')->nullable()->after('shein_item_id');
            $table->string('shein_image')->nullable()->after('shein_name');
            $table->string('shein_url')->nullable()->after('shein_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropColumn(['is_shein', 'shein_item_id', 'shein_name', 'shein_image', 'shein_url']);
        });
    }
};
