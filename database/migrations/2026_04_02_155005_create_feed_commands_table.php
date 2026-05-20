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
        Schema::create('feed_commands', function (Blueprint $table) {
    $table->id();
    $table->foreignId('device_id')->constrained()->cascadeOnDelete();
    $table->foreignId('feeding_schedule_id')->nullable()->constrained()->nullOnDelete();
    $table->string('command_type')->default('feed_now');
    $table->string('source'); // schedule, dashboard, button
    $table->timestamp('scheduled_for')->nullable();
    $table->enum('status', ['pending', 'sent', 'executed', 'failed'])->default('pending');
    $table->timestamp('executed_at')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_commands');
    }
};
