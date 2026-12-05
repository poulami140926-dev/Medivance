<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'parent_name',
        'email',
        'phone',
        'city',
        'course',
        'current_class',
        'learning_mode',
        'enquiry_type',
        'transaction_id',
        'message',
        'source_page',
        'source_form',
    ];
}
