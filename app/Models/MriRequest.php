<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'request_number',
    'patient_id',
    'mri_type_id',
    'referring_doctor_name',
    'received_by_user_id',
    'requested_at',
    'expected_turn_date',
    'expected_turn_number',
    'priority_level',
    'request_status',
    'rejection_reason',
    'scheduled_at',
    'done_at',
    'notes',
])]
class MriRequest extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'expected_turn_date' => 'date',
            'scheduled_at' => 'datetime',
            'done_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function mriType(): BelongsTo
    {
        return $this->belongsTo(MriType::class);
    }

    public function receivedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by_user_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class);
    }
}
