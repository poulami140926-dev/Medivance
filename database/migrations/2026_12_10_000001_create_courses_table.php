<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 50)->unique();
            $table->string('category', 80);
            $table->string('target_class', 100);
            $table->string('duration', 100);
            $table->string('delivery_mode', 100);
            $table->text('description')->nullable();
            $table->unsignedInteger('offline_fee')->nullable();
            $table->unsignedInteger('online_fee')->nullable();
            $table->unsignedInteger('admission_fee')->default(0);
            $table->string('batch_slot', 120)->nullable();
            $table->unsignedInteger('total_seats')->nullable();
            $table->unsignedInteger('enrolled_seats')->default(0);
            $table->string('icon', 100)->default('bi-book');
            $table->string('status', 20)->default('Active');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
