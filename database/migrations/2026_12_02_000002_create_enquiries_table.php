<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('parent_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30);
            $table->string('city')->nullable();
            $table->string('course')->nullable();
            $table->string('current_class', 100)->nullable();
            $table->string('learning_mode', 100)->nullable();
            $table->string('enquiry_type', 100)->nullable();
            $table->text('message')->nullable();
            $table->string('source_page');
            $table->string('source_form');
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
