<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('center_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_center_id')->constrained()->cascadeOnDelete();
            $table->string('voucher_number', 30)->nullable()->unique();
            $table->string('title', 180);
            $table->string('category', 80);
            $table->date('expense_date');
            $table->unsignedInteger('amount');
            $table->string('payment_mode', 40);
            $table->string('vendor', 150)->nullable();
            $table->string('bill_number', 100)->nullable();
            $table->string('attachment_path')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['study_center_id', 'expense_date']);
            $table->index(['study_center_id', 'category', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('center_expenses');
    }
};
