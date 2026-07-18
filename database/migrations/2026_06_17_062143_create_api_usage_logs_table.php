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
        Schema::create('api_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->string('endpoint')->index();
            $table->string('method')->default('GET');
            $table->json('parameters')->nullable();
            $table->integer('response_time')->nullable();
            $table->boolean('success')->default(true);
            $table->integer('status_code')->nullable();
            $table->text('error_message')->nullable();
            $table->string('cache_hit')->default('false');
            $table->timestamp('created_at')->useCurrent();
            
            // Indexes for faster queries
            $table->index('created_at');
            $table->index('success');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_usage_logs');
    }
};
