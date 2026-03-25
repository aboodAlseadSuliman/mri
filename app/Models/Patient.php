<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'first_name',
    'father_name',
    'last_name',
    'full_name',
    'national_id',
    'mobile',
    'gender',
    'birth_date',
    'address',
    'notes',
])]
class Patient extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (Patient $patient): void {
            $patient->full_name = trim(implode(' ', array_filter([
                $patient->first_name,
                $patient->father_name,
                $patient->last_name,
            ])));
        });
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function mriRequests(): HasMany
    {
        return $this->hasMany(MriRequest::class);
    }
}
