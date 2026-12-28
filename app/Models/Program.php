<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'slug',
        'degree',
        'level_label',
        'title',
        'short_title',
        'accreditation',
        'duration',
        'program_count',
        'summary',
        'description',
        'requirements',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
        ];
    }
}
