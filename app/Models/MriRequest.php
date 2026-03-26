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
    'accepted_at',
    'expected_turn_date',
    'expected_turn_number',
    'priority_level',
    'request_status',
    'rejection_reason',
    'scheduled_at',
    'appointment_time',
    'done_at',
    'notes',
])]
class MriRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_DONE = 'done';

    public const STATUS_CANCELLED = 'cancelled';

    protected static function booted(): void
    {
        static::saving(function (MriRequest $request): void {
            if (blank($request->scheduled_at)) {
                $request->expected_turn_number = null;

                return;
            }

            if (
                $request->exists &&
                filled($request->expected_turn_number) &&
                ! $request->isDirty('scheduled_at')
            ) {
                return;
            }

            $request->expected_turn_number = $request->generateExpectedTurnNumber();
        });

        static::created(function (MriRequest $request): void {
            $request->statusHistories()->create([
                'old_status' => null,
                'new_status' => $request->request_status,
                'changed_by_user_id' => auth()->id() ?? $request->received_by_user_id,
                'change_note' => 'تم إنشاء الطلب بالحالة الحالية.',
            ]);
        });

        static::updated(function (MriRequest $request): void {
            if (! $request->wasChanged('request_status')) {
                return;
            }

            $request->statusHistories()->create([
                'old_status' => $request->getOriginal('request_status'),
                'new_status' => $request->request_status,
                'changed_by_user_id' => auth()->id() ?? $request->received_by_user_id,
                'change_note' => 'تم تغيير حالة الطلب.',
            ]);
        });
    }

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'accepted_at' => 'datetime',
            'expected_turn_date' => 'datetime',
            'scheduled_at' => 'date',
            'done_at' => 'datetime',
        ];
    }

    protected function generateExpectedTurnNumber(): int
    {
        $query = static::query()
            ->whereDate('scheduled_at', $this->scheduled_at);

        if ($this->exists) {
            $query->whereKeyNot($this->getKey());
        }

        return ((int) $query->max('expected_turn_number')) + 1;
    }

    public static function getStatusOptions(): array
    {
        return [
            static::STATUS_PENDING => 'قيد الانتظار',
            static::STATUS_ACCEPTED => 'مقبول',
            static::STATUS_REJECTED => 'مرفوض',
            static::STATUS_DONE => 'تم التنفيذ',
            static::STATUS_CANCELLED => 'ملغي',
        ];
    }

    public static function getStatusLabel(?string $status): ?string
    {
        return static::getStatusOptions()[$status] ?? $status;
    }

    public static function getStatusColor(?string $status): string
    {
        return match ($status) {
            static::STATUS_ACCEPTED => 'success',
            static::STATUS_REJECTED => 'danger',
            static::STATUS_DONE => 'info',
            static::STATUS_CANCELLED => 'gray',
            default => 'primary',
        };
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
