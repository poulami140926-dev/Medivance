<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentReceipt extends Model
{
    protected $fillable = [
        'study_center_id',
        'student_id',
        'student_invoice_id',
        'receipt_number',
        'receipt_date',
        'fee_head',
        'amount',
        'payment_mode',
        'transaction_reference',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'receipt_date' => 'date',
            'amount' => 'integer',
        ];
    }

    public static function issue(array $attributes): self
    {
        $receipt = self::create($attributes);
        $receipt->receipt_number = sprintf('RCP-%s-%06d', $receipt->receipt_date->format('Y'), $receipt->id);
        $receipt->save();

        return $receipt;
    }

    public function studyCenter(): BelongsTo
    {
        return $this->belongsTo(StudyCenter::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(StudentInvoice::class, 'student_invoice_id');
    }
}
