<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyCenter extends Model
{
    protected $fillable = [
        'portal_user_id',
        'name',
        'code',
        'center_type',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pin_code',
        'status',
        'is_portal_enabled',
        'contact_person_name',
        'contact_person_phone',
        'contact_person_email',
        'contact_person_designation',
        'contact_person_address',
    ];

    protected function casts(): array
    {
        return [
            'is_portal_enabled' => 'boolean',
        ];
    }

    public function portalUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'portal_user_id');
    }
}
