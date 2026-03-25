<?php

namespace Database\Factories;

use App\Models\MriRequest;
use App\Models\MriType;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<MriRequest>
 */
class MriRequestFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement([
            'pending', 'pending', 'accepted', 'accepted', 'scheduled',
            'done', 'rejected', 'cancelled',
        ]);

        $requestedAt = Carbon::instance(fake()->dateTimeBetween('-20 days', 'now'));
        $expectedTurnDate = in_array($status, ['pending', 'accepted', 'scheduled'], true)
            ? $requestedAt->copy()->addDays(fake()->numberBetween(2, 14))
            : null;
        $scheduledAt = in_array($status, ['scheduled', 'done'], true)
            ? $requestedAt->copy()->addDays(fake()->numberBetween(1, 10))->setTime(fake()->numberBetween(8, 15), 0)
            : null;
        $doneAt = $status === 'done'
            ? $scheduledAt?->copy()->addHours(fake()->numberBetween(1, 3))
            : null;

        return [
            'request_number' => 'MRI-' . fake()->unique()->numerify('######'),
            'patient_id' => Patient::query()->inRandomOrder()->value('id'),
            'mri_type_id' => MriType::query()->inRandomOrder()->value('id'),
            'referring_doctor_name' => fake('ar_SA')->randomElement([
                'د. أحمد يوسف',
                'د. لينا العلي',
                'د. سامر الخطيب',
                'د. نور الدين الحسن',
                'د. رنا المصري',
            ]),
            'received_by_user_id' => User::query()->where('is_active', true)->inRandomOrder()->value('id'),
            'requested_at' => $requestedAt,
            'expected_turn_date' => $expectedTurnDate,
            'expected_turn_number' => fake()->optional(0.7)->numberBetween(1, 50),
            'priority_level' => fake()->randomElement(['normal', 'normal', 'normal', 'urgent']),
            'request_status' => $status,
            'rejection_reason' => $status === 'rejected'
                ? fake('ar_SA')->randomElement([
                    'الطلب غير مكتمل',
                    'لا توجد استطبابات كافية',
                    'المريض بحاجة لمراجعة الطبيب المحول',
                ])
                : null,
            'scheduled_at' => $scheduledAt,
            'done_at' => $doneAt,
            'notes' => fake()->optional(0.5)->randomElement([
                'طلب إسعافي نسبيًا',
                'تمت مراجعة الملف الطبي',
                'ينتظر توفر موعد مناسب',
                'أولوية متوسطة',
            ]),
        ];
    }
}
