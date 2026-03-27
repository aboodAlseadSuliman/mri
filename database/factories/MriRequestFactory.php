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
        $arabicFaker = \Faker\Factory::create('ar_SA');

        $status = $this->faker->randomElement([
            MriRequest::STATUS_PENDING,
            MriRequest::STATUS_PENDING,
            MriRequest::STATUS_ACCEPTED,
            MriRequest::STATUS_ACCEPTED,
            MriRequest::STATUS_DONE,
            MriRequest::STATUS_REJECTED,
            MriRequest::STATUS_CANCELLED,
        ]);

        $requestedAt = Carbon::instance($this->faker->dateTimeBetween('-20 days', 'now'));
        $expectedTurnDate = in_array($status, [MriRequest::STATUS_PENDING, MriRequest::STATUS_ACCEPTED], true)
            ? $requestedAt->copy()
                ->addDays($this->faker->numberBetween(10, 60))
                ->setTime($this->faker->numberBetween(8, 15), 0)
            : null;
        $scheduledAt = in_array($status, [MriRequest::STATUS_ACCEPTED, MriRequest::STATUS_DONE], true)
            ? $requestedAt->copy()->addDays($this->faker->numberBetween(15, 60))->startOfDay()
            : null;
        $appointmentTime = in_array($status, [MriRequest::STATUS_ACCEPTED, MriRequest::STATUS_DONE], true)
            ? sprintf('%02d:00:00', $this->faker->numberBetween(8, 15))
            : null;
        $doneAt = $status === MriRequest::STATUS_DONE
            ? $scheduledAt?->copy()->setTime((int) substr((string) $appointmentTime, 0, 2), 0)->addHours($this->faker->numberBetween(1, 3))
            : null;

        return [
            'request_number' => 'MRI-' . $this->faker->unique()->numerify('######'),
            'patient_id' => Patient::query()->inRandomOrder()->value('id'),
            'mri_type_id' => MriType::query()->inRandomOrder()->value('id'),
            'referring_doctor_name' => $arabicFaker->randomElement([
                'د. أحمد يوسف',
                'د. لينا العلي',
                'د. سامر الخطيب',
                'د. نور الدين الحسن',
                'د. رنا المصري',
            ]),
            'received_by_user_id' => User::query()->where('is_active', true)->inRandomOrder()->value('id'),
            'requested_at' => $requestedAt,
            'accepted_at' => null,
            'expected_turn_date' => $expectedTurnDate,
            'expected_turn_number' => null,
            'priority_level' => $this->faker->randomElement(['normal', 'normal', 'normal', 'urgent']),
            'request_status' => $status,
            'rejection_reason' => $status === MriRequest::STATUS_REJECTED
                ? $arabicFaker->randomElement([
                    'الطلب غير مكتمل',
                    'لا توجد استطبابات كافية',
                    'المريض بحاجة لمراجعة الطبيب المحول',
                ])
                : null,
            'scheduled_at' => $scheduledAt,
            'appointment_time' => $appointmentTime,
            'done_at' => $doneAt,
            'notes' => $this->faker->optional(0.5)->randomElement([
                'طلب إسعافي نسبيًا',
                'تمت مراجعة الملف الطبي',
                'ينتظر توفر موعد مناسب',
                'أولوية متوسطة',
            ]),
        ];
    }
}
