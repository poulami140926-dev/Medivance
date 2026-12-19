<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorCounter extends Model
{
    protected $fillable = [
        'key',
        'total_visits',
    ];

    protected function casts(): array
    {
        return [
            'total_visits' => 'integer',
        ];
    }

    public static function main(): self
    {
        return static::query()->firstOrCreate(
            ['key' => 'main'],
            ['total_visits' => 317]
        );
    }
}
