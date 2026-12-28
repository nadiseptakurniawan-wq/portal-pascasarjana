<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Seminar extends Model
{
    protected $fillable = [
        'title',
        'description',
        'program_name',
        'seminar_date',
        'time_range',
        'location',
        'short_location',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'seminar_date' => 'date',
        ];
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'dibuka' => 'Pendaftaran Dibuka',
            'umum' => 'Terbuka untuk Umum',
            'terbatas' => 'Kuota Terbatas',
            'selesai' => 'Selesai',
            default => ucfirst((string) $this->status),
        });
    }

    protected function badgeVariant(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            'dibuka' => 'success',
            'umum' => 'status',
            'terbatas' => 'warning',
            default => 'neutral',
        });
    }
}
