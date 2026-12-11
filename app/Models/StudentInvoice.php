<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentInvoice extends Model
{
    protected $fillable = [
        'study_center_id',
        'student_id',
        'course_id',
        'batch_id',
        'invoice_number',
        'invoice_date',
        'course_name',
        'course_category',
        'learning_mode',
        'preferred_batch',
        'course_fee',
        'admission_fee',
        'discount_amount',
        'total_fee',
        'payment_plan',
        'paid_amount',
        'balance_amount',
        'payment_mode',
        'transaction_reference',
        'payment_remarks',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'course_fee' => 'integer',
            'admission_fee' => 'integer',
            'discount_amount' => 'integer',
            'total_fee' => 'integer',
            'paid_amount' => 'integer',
            'balance_amount' => 'integer',
        ];
    }

    public function studyCenter(): BelongsTo
    {
        return $this->belongsTo(StudyCenter::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CenterBatch::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(StudentReceipt::class, 'student_invoice_id');
    }
}
