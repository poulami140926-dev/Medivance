<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'study_center_id',
        'course_id',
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
            'discount_amount' => 'integer',
            'course_fee' => 'integer',
            'admission_fee' => 'integer',
            'total_fee' => 'integer',
            'paid_amount' => 'integer',
            'balance_amount' => 'integer',
        ];
    }

    public function studyCenter(): BelongsTo
    {
        return $this->belongsTo(StudyCenter::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
