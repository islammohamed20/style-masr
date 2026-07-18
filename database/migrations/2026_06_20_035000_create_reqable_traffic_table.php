<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reqable_traffic', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->nullable()->index();
            $table->string('method', 10)->nullable()->index();
            $table->text('url')->nullable();
            $table->string('host')->nullable()->index();
            $table->string('scheme')->nullable();
            $table->integer('status')->nullable()->index();
            $table->string('content_type')->nullable();
            $table->integer('request_body_size')->nullable();
            $table->integer('response_body_size')->nullable();
            $table->bigInteger('time')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->json('raw_entry')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reqable_traffic');
    }
};
