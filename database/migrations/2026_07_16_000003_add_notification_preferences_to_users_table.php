<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notify_email')->default(true)->after('phone_verified_at');
            $table->boolean('notify_whatsapp')->default(false)->after('notify_email');
            $table->boolean('notification_preferences_set')->default(false)->after('notify_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notify_email', 'notify_whatsapp', 'notification_preferences_set']);
        });
    }
};
