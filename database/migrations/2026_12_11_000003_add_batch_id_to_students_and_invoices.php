<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->foreignId('batch_id')->nullable()->constrained('center_batches')->nullOnDelete();
        });

        Schema::table('student_invoices', function (Blueprint $table): void {
            $table->foreignId('batch_id')->nullable()->constrained('center_batches')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('student_invoices', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('batch_id');
        });

        Schema::table('students', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('batch_id');
        });
    }
};
