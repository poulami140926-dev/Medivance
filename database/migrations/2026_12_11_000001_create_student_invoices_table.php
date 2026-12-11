<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_center_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('invoice_number', 32)->nullable()->unique();
            $table->date('invoice_date');
            $table->string('course_name', 150);
            $table->string('course_category', 80);
            $table->string('learning_mode', 30);
            $table->string('preferred_batch', 100);
            $table->unsignedInteger('course_fee');
            $table->unsignedInteger('admission_fee')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('total_fee');
            $table->string('payment_plan', 30);
            $table->unsignedInteger('paid_amount')->default(0);
            $table->unsignedInteger('balance_amount');
            $table->string('payment_mode', 30);
            $table->string('transaction_reference', 100)->nullable();
            $table->text('payment_remarks')->nullable();
            $table->timestamps();

            $table->index(['study_center_id', 'student_id', 'invoice_date']);
        });

        DB::table('students')->orderBy('id')->chunkById(500, function ($students): void {
            foreach ($students as $student) {
                $invoiceDate = date('Y-m-d', strtotime($student->created_at));
                $invoiceId = DB::table('student_invoices')->insertGetId([
                    'study_center_id' => $student->study_center_id,
                    'student_id' => $student->id,
                    'course_id' => $student->course_id,
                    'invoice_date' => $invoiceDate,
                    'course_name' => $student->course_name,
                    'course_category' => $student->course_category,
                    'learning_mode' => $student->learning_mode,
                    'preferred_batch' => $student->preferred_batch,
                    'course_fee' => $student->course_fee,
                    'admission_fee' => $student->admission_fee,
                    'discount_amount' => $student->discount_amount,
                    'total_fee' => $student->total_fee,
                    'payment_plan' => $student->payment_plan,
                    'paid_amount' => $student->paid_amount,
                    'balance_amount' => $student->balance_amount,
                    'payment_mode' => $student->payment_mode,
                    'transaction_reference' => $student->transaction_reference,
                    'payment_remarks' => $student->payment_remarks,
                    'created_at' => $student->created_at,
                    'updated_at' => $student->updated_at,
                ]);
                DB::table('student_invoices')
                    ->where('id', $invoiceId)
                    ->update(['invoice_number' => sprintf('INV-%s-%06d', date('Y', strtotime($invoiceDate)), $invoiceId)]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_invoices');
    }
};
