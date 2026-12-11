<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_receipts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('study_center_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_invoice_id')->constrained('student_invoices')->cascadeOnDelete();
            $table->string('receipt_number', 32)->nullable()->unique();
            $table->date('receipt_date');
            $table->string('fee_head', 40);
            $table->unsignedInteger('amount');
            $table->string('payment_mode', 30);
            $table->string('transaction_reference', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['study_center_id', 'receipt_date']);
            $table->index(['student_id', 'student_invoice_id']);
        });

        DB::table('student_invoices')
            ->where('paid_amount', '>', 0)
            ->orderBy('id')
            ->chunkById(500, function ($invoices): void {
                foreach ($invoices as $invoice) {
                    if ($invoice->admission_fee > 0 && $invoice->paid_amount <= $invoice->admission_fee) {
                        $feeHead = 'Admission Fee';
                    } elseif ($invoice->admission_fee > 0) {
                        $feeHead = 'Admission + Course Fee';
                    } else {
                        $feeHead = 'Course Fee';
                    }

                    $receiptId = DB::table('student_receipts')->insertGetId([
                        'study_center_id' => $invoice->study_center_id,
                        'student_id' => $invoice->student_id,
                        'student_invoice_id' => $invoice->id,
                        'receipt_date' => $invoice->invoice_date,
                        'fee_head' => $feeHead,
                        'amount' => $invoice->paid_amount,
                        'payment_mode' => $invoice->payment_mode,
                        'transaction_reference' => $invoice->transaction_reference,
                        'remarks' => $invoice->payment_remarks,
                        'created_at' => $invoice->created_at,
                        'updated_at' => $invoice->updated_at,
                    ]);

                    DB::table('student_receipts')
                        ->where('id', $receiptId)
                        ->update([
                            'receipt_number' => sprintf('RCP-%s-%06d', date('Y', strtotime($invoice->invoice_date)), $receiptId),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_receipts');
    }
};
