<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feeding_schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('feed_command_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source'); // schedule, dashboard, button
            $table->timestamp('executed_at');
            $table->string('result')->default('success'); // success / failed
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_logs');
    }
};