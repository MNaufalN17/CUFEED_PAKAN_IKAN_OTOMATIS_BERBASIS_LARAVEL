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
    Schema::create('feeding_schedule_days', function (Blueprint $table) {
        $table->id();
        $table->foreignId('feeding_schedule_id')->constrained()->cascadeOnDelete();
        $table->unsignedTinyInteger('weekday');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('feeding_schedule_days');
}
};
