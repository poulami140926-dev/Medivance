<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'name',
        'code',
        'category',
        'target_class',
        'duration',
        'delivery_mode',
        'description',
        'offline_fee',
        'online_fee',
        'admission_fee',
        'batch_slot',
        'total_seats',
        'enrolled_seats',
        'icon',
        'status',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'offline_fee' => 'integer',
            'online_fee' => 'integer',
            'admission_fee' => 'integer',
            'total_seats' => 'integer',
            'enrolled_seats' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereIn('status', ['Active', 'Upcoming']);
    }
}
