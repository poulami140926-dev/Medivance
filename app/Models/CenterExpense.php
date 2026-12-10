<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CenterExpense extends Model
{
    protected $fillable = [
        'study_center_id',
        'voucher_number',
        'title',
        'category',
        'expense_date',
        'amount',
        'payment_mode',
        'vendor',
        'bill_number',
        'attachment_path',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'expense_date' => 'date',
            'amount' => 'integer',
        ];
    }

    public function studyCenter(): BelongsTo
    {
        return $this->belongsTo(StudyCenter::class);
    }
}
