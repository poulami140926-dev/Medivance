<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_center_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('student_code', 30)->nullable()->unique();
            $table->string('receipt_code', 30)->nullable()->unique();
            $table->string('student_name', 150);
            $table->date('date_of_birth');
            $table->string('gender', 20);
            $table->string('student_phone', 10);
            $table->string('whatsapp_phone', 10)->nullable();
            $table->string('email')->nullable();
            $table->text('student_identifier')->nullable();
            $table->string('guardian_name', 150);
            $table->string('guardian_phone', 10);
            $table->string('guardian_relationship', 30)->nullable();
            $table->text('street_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('district_state', 150)->nullable();
            $table->string('pin_code', 6)->nullable();
            $table->string('current_class', 100);
            $table->string('education_board', 100)->nullable();
            $table->string('last_exam_marks', 12)->nullable();
            $table->string('school_name', 150)->nullable();
            $table->date('admission_date')->nullable();
            $table->string('learning_mode', 30);
            $table->string('course_name', 150);
            $table->string('course_category', 80);
            $table->string('preferred_batch', 100);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('course_fee');
            $table->unsignedInteger('admission_fee')->default(0);
            $table->unsignedInteger('total_fee');
            $table->string('payment_plan', 30);
            $table->unsignedInteger('paid_amount')->default(0);
            $table->unsignedInteger('balance_amount');
            $table->string('payment_mode', 30);
            $table->string('transaction_reference', 100)->nullable();
            $table->text('payment_remarks')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('aadhaar_document_path')->nullable();
            $table->string('marksheet_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->timestamps();

            $table->index(['study_center_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
