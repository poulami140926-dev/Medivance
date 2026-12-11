<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CenterBatch extends Model
{
    protected $fillable = [
        'study_center_id',
        'batch_code',
        'name',
        'start_time',
        'end_time',
        'delivery_mode',
        'status',
    ];

    public function studyCenter(): BelongsTo
    {
        return $this->belongsTo(StudyCenter::class);
    }
}
