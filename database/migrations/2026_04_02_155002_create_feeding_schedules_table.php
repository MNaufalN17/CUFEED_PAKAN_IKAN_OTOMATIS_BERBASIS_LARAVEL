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
    Schema::create('feeding_schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('device_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->enum('schedule_type', ['one_time', 'daily', 'weekly']);
        $table->enum('repeat_mode', ['once', 'until_date', 'forever'])->default('once');
        $table->date('start_date');
        $table->date('end_date')->nullable();
        $table->string('timezone')->default('Asia/Jakarta');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('feeding_schedules');
}
};
