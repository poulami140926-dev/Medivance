<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('center_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_center_id')->constrained()->cascadeOnDelete();
            $table->string('batch_code', 20);
            $table->string('name', 80);
            $table->time('start_time');
            $table->time('end_time');
            $table->string('delivery_mode', 20);
            $table->string('status', 20)->default('Active');
            $table->timestamps();

            $table->unique(['study_center_id', 'batch_code']);
            $table->index(['study_center_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('center_batches');
    }
};
