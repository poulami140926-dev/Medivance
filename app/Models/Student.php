<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Authenticatable
{
    protected $fillable = [
        'study_center_id',
        'course_id',
        'batch_id',
        'password',
        'student_code',
        'receipt_code',
        'student_name',
        'date_of_birth',
        'gender',
        'student_phone',
        'whatsapp_phone',
        'email',
        'student_identifier',
        'guardian_name',
        'guardian_phone',
        'guardian_relationship',
        'street_address',
        'city',
        'district_state',
        'pin_code',
        'current_class',
        'education_board',
        'last_exam_marks',
        'school_name',
        'admission_date',
        'learning_mode',
        'course_name',
        'course_category',
        'preferred_batch',
        'discount_amount',
        'course_fee',
        'admission_fee',
        'total_fee',
        'payment_plan',
        'paid_amount',
        'balance_amount',
        'payment_mode',
        'transaction_reference',
        'payment_remarks',
        'photo_path',
        'aadhaar_document_path',
        'marksheet_path',
        'signature_path',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
            'student_identifier' => 'encrypted',
            'password' => 'hashed',
            'discount_amount' => 'integer',
            'course_fee' => 'integer',
            'admission_fee' => 'integer',
            'total_fee' => 'integer',
            'paid_amount' => 'integer',
            'balance_amount' => 'integer',
        ];
    }

    protected $hidden = ['password'];

    public function studyCenter(): BelongsTo
    {
        return $this->belongsTo(StudyCenter::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CenterBatch::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(StudentInvoice::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(StudentReceipt::class);
    }
}
