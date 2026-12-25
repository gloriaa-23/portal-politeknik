<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionProfile extends Model
{
    protected $fillable = [
        'institution_name',
        'tagline',
        'founded_year',
        'accreditation',
        'history',
        'address',
        'phone',
        'partnership_phone',
        'email',
        'partnership_email',
        'office_hours',
        'website',
        'instagram',
        'linkedin',
        'youtube',
        'map_label',
        'map_latitude',
        'map_longitude',
    ];

    protected function casts(): array
    {
        return [
            'founded_year' => 'integer',
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'institution_name' => 'Politeknik Cipta Teknologi',
            'tagline' => 'Pendidikan Vokasi & Kemitraan Industri',
        ]);
    }
}
