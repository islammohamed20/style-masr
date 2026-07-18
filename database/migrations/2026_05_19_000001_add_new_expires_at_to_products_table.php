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
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'new_expires_at')) {
                $table->date('new_expires_at')->nullable()->after('is_new');
                $table->index('new_expires_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'new_expires_at')) {
                $table->dropIndex(['new_expires_at']);
                $table->dropColumn('new_expires_at');
            }
        });
    }
};
