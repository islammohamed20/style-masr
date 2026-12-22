<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Production already has this column (it was added by hand), so only fill the gap. */
    public function up(): void
    {
        if (!Schema::hasColumn('cart_items', 'shein_size')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->string('shein_size')->nullable()->after('shein_color');
            });
        }
    }

    public function down(): void
    {
        // Left in place: the column may predate this migration.
    }
};
