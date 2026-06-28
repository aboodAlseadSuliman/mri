<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

#[Fillable([
    'request_number',
    'patient_id',
    'mri_type_id',
    'referring_doctor_name',
    'received_by_user_id',
    'requested_at',
    'accepted_at',
    'accepted_by_user_id',
    'expected_turn_date',
    'expected_turn_number',
    'priority_level',
    'request_status',
    'rejection_reason',
    'scheduled_at',
    'appointment_time',
    'done_at',
    'done_by_user_id',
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

    /**
     * Allowed forward-only transitions. A request can never return to a
     * previous status (e.g. an accepted request cannot go back to pending).
     */
    public const STATUS_FLOW = [
        self::STATUS_PENDING => [self::STATUS_ACCEPTED, self::STATUS_REJECTED, self::STATUS_CANCELLED],
        self::STATUS_ACCEPTED => [self::STATUS_DONE, self::STATUS_CANCELLED],
        self::STATUS_REJECTED => [],
        self::STATUS_DONE => [],
        self::STATUS_CANCELLED => [],
    ];

    protected static function booted(): void
    {
        static::creating(function (MriRequest $request): void {
            if (blank($request->requested_at)) {
                $request->requested_at = now();
            }

            if (blank($request->received_by_user_id)) {
                $request->received_by_user_id = auth()->id();
            }

            if (blank($request->request_status)) {
                $request->request_status = self::STATUS_PENDING;
            }

            if (blank($request->request_number)) {
                $request->request_number = static::generateRequestNumber($request->requested_at);
            }
        });

        static::updating(function (MriRequest $request): void {
            if (! $request->isDirty('request_status')) {
                return;
            }

            $from = $request->getOriginal('request_status');
            $to = $request->request_status;

            if (! static::canTransition($from, $to)) {
                throw ValidationException::withMessages([
                    'request_status' => 'لا يمكن إرجاع الطلب إلى حالة سابقة. الانتقال غير مسموح من "'
                        . (static::getStatusLabel($from) ?? $from) . '" إلى "'
                        . (static::getStatusLabel($to) ?? $to) . '".',
                ]);
            }
        });

        static::saving(function (MriRequest $request): void {
            $request->applyStatusSideEffects();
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

    /**
     * Keep timestamps, actors and scheduling consistent with the request status.
     */
    protected function applyStatusSideEffects(): void
    {
        switch ($this->request_status) {
            case self::STATUS_ACCEPTED:
                if (blank($this->scheduled_at)) {
                    $this->scheduled_at = static::firstAvailableDate();
                }

                $this->expected_turn_number = static::assignTurnNumberForDate(
                    $this->scheduled_at,
                    $this->exists ? $this->getKey() : null,
                );

                if (blank($this->accepted_at)) {
                    $this->accepted_at = now();
                }

                if (blank($this->accepted_by_user_id)) {
                    $this->accepted_by_user_id = auth()->id();
                }
                break;

            case self::STATUS_DONE:
                // The request keeps the scheduling assigned at acceptance.
                if (blank($this->done_at)) {
                    $this->done_at = now();
                }

                if (blank($this->done_by_user_id)) {
                    $this->done_by_user_id = auth()->id();
                }
                break;

            default:
                // pending / rejected / cancelled never hold a schedule.
                $this->scheduled_at = null;
                $this->appointment_time = null;
                $this->expected_turn_number = null;
                break;
        }
    }

    /**
     * Build a daily, resettable request number such as MRI-2026-03-26-001.
     */
    public static function generateRequestNumber(mixed $receivedAt = null): string
    {
        $date = $receivedAt ? Carbon::parse($receivedAt) : now();
        $prefix = 'MRI-' . $date->format('Y-m-d') . '-';

        $lastNumber = static::query()
            ->where('request_number', 'like', $prefix . '%')
            ->orderByDesc('request_number')
            ->value('request_number');

        $sequence = $lastNumber ? ((int) substr($lastNumber, -3)) + 1 : 1;

        return $prefix . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
    }

    public static function allowedNextStatuses(?string $current): array
    {
        return self::STATUS_FLOW[$current] ?? [];
    }

    public static function canTransition(?string $from, ?string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        return in_array($to, self::allowedNextStatuses($from), true);
    }

    /**
     * The maximum number of accepted requests allowed for a given day,
     * honouring any admin per-day override over the global default.
     */
    public static function capacityForDate(mixed $date): int
    {
        $day = Carbon::parse($date)->toDateString();

        $override = DailyCapacity::query()->whereDate('date', $day)->value('capacity');

        return $override !== null ? (int) $override : Setting::dailyRequestCapacity();
    }

    public static function scheduledCountForDate(mixed $date, ?int $exceptId = null): int
    {
        $query = static::query()
            ->whereIn('request_status', [self::STATUS_ACCEPTED, self::STATUS_DONE])
            ->whereDate('scheduled_at', Carbon::parse($date)->toDateString());

        if ($exceptId) {
            $query->whereKeyNot($exceptId);
        }

        return $query->count();
    }

    public static function dateHasCapacity(mixed $date, ?int $exceptId = null): bool
    {
        if (Holiday::isHoliday($date)) {
            return false;
        }

        return static::scheduledCountForDate($date, $exceptId) < static::capacityForDate($date);
    }

    /**
     * أول يوم عمل (ليس عطلة) يقع بعد التاريخ المعطى — يُستخدم في إزاحة المواعيد.
     */
    public static function nextOpenDate(Carbon $after): Carbon
    {
        $day = $after->copy()->addDay()->startOfDay();

        for ($i = 0; $i < 730; $i++) {
            if (! Holiday::isHoliday($day)) {
                return $day->copy();
            }

            $day->addDay();
        }

        return $day;
    }

    /**
     * عند تحويل يوم إلى عطلة: نزيح كل المواعيد المقبولة المجدولة في ذلك اليوم
     * أو بعده يوماً واحداً للأمام (مع تخطّي أيام العطل)، فيبقى الفوج متماسكاً
     * ويصبح يوم العطلة فارغاً. تُعالَج الأحدث أولاً حتى لا تتزاحم الأفواج.
     *
     * @return int عدد المواعيد التي تمت إزاحتها
     */
    public static function shiftAppointmentsForHoliday(mixed $holidayDate): int
    {
        $from = Carbon::parse($holidayDate)->startOfDay();

        $affected = static::query()
            ->where('request_status', self::STATUS_ACCEPTED)
            ->whereNotNull('scheduled_at')
            ->whereDate('scheduled_at', '>=', $from->toDateString())
            ->orderByDesc('scheduled_at')
            ->orderByDesc('expected_turn_number')
            ->get(['id', 'scheduled_at']);

        if ($affected->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($affected): void {
            foreach ($affected as $request) {
                $newDate = static::nextOpenDate(Carbon::parse($request->scheduled_at));

                // تحديث مباشر دون أحداث النموذج: الفوج ينتقل كاملاً فيبقى رقم الدور صالحاً.
                DB::table('mri_requests')
                    ->where('id', $request->id)
                    ->update([
                        'scheduled_at' => $newDate->toDateString(),
                        'updated_at' => now(),
                    ]);
            }
        });

        return $affected->count();
    }

    /**
     * Find the earliest day (from today onward) that still has free capacity.
     */
    public static function firstAvailableDate(?Carbon $from = null): Carbon
    {
        $day = ($from ?? now())->copy()->startOfDay();

        for ($i = 0; $i < 730; $i++) {
            if (static::dateHasCapacity($day)) {
                return $day->copy();
            }

            $day->addDay();
        }

        return $day;
    }

    /**
     * Pick the lowest free turn number for the day, reusing gaps left by
     * cancelled requests so numbers stay compact within the daily capacity.
     */
    public static function assignTurnNumberForDate(mixed $date, ?int $exceptId = null): int
    {
        $query = static::query()
            ->whereIn('request_status', [self::STATUS_ACCEPTED, self::STATUS_DONE])
            ->whereDate('scheduled_at', Carbon::parse($date)->toDateString());

        if ($exceptId) {
            $query->whereKeyNot($exceptId);
        }

        $used = $query->pluck('expected_turn_number')
            ->filter()
            ->map(fn ($value) => (int) $value)
            ->all();

        for ($number = 1; ; $number++) {
            if (! in_array($number, $used, true)) {
                return $number;
            }
        }
    }

    public static function getStatusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'قيد الانتظار',
            self::STATUS_ACCEPTED => 'مقبول',
            self::STATUS_REJECTED => 'مرفوض',
            self::STATUS_DONE => 'تم التنفيذ',
            self::STATUS_CANCELLED => 'ملغي',
        ];
    }

    public static function getStatusLabel(?string $status): ?string
    {
        return static::getStatusOptions()[$status] ?? $status;
    }

    public static function getStatusColor(?string $status): string
    {
        return match ($status) {
            self::STATUS_ACCEPTED => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_DONE => 'info',
            self::STATUS_CANCELLED => 'gray',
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

    public function acceptedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by_user_id');
    }

    public function doneByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'done_by_user_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(RequestStatusHistory::class);
    }
}
