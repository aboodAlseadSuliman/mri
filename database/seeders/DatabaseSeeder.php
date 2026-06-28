<?php

namespace Database\Seeders;

use App\Models\MriRequest;
use App\Models\MriType;
use App\Models\Patient;
use App\Models\RequestStatusHistory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate([
            'email' => 'admin@mri.local',
        ], [
            'name' => 'مدير النظام',
            'username' => 'admin',
            'phone' => '0999999999',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        User::updateOrCreate([
            'email' => 'radiologist@mri.local',
        ], [
            'name' => 'الطبيب المنفّذ',
            'username' => 'radiologist',
            'phone' => '0988888888',
            'password' => Hash::make('password'),
            'role' => 'radiologist',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        if (User::query()->count() < 15) {
            User::factory(15 - User::query()->count())->create([
                'is_active' => true,
            ]);
        }

        $mriTypes = [
            ['name' => 'MRI Brain', 'code' => 'BRAIN'],
            ['name' => 'MRI Cervical Spine', 'code' => 'CSPINE'],
            ['name' => 'MRI Dorsal Spine', 'code' => 'DSPINE'],
            ['name' => 'MRI Lumbar Spine', 'code' => 'LSPINE'],
            ['name' => 'MRI Shoulder', 'code' => 'SHOULDER'],
            ['name' => 'MRI Elbow', 'code' => 'ELBOW'],
            ['name' => 'MRI Wrist', 'code' => 'WRIST'],
            ['name' => 'MRI Hip', 'code' => 'HIP'],
            ['name' => 'MRI Knee', 'code' => 'KNEE'],
            ['name' => 'MRI Ankle', 'code' => 'ANKLE'],
            ['name' => 'MRI Abdomen', 'code' => 'ABDOMEN'],
            ['name' => 'MRI Pelvis', 'code' => 'PELVIS'],
            ['name' => 'MRI Pituitary', 'code' => 'PITUITARY'],
            ['name' => 'MRI MRCP', 'code' => 'MRCP'],
            ['name' => 'MRI Angiography', 'code' => 'MRA'],
        ];

        foreach ($mriTypes as $type) {
            MriType::updateOrCreate(
                ['code' => $type['code']],
                [
                    'name' => $type['name'],
                    'is_active' => true,
                ],
            );
        }

        if (Patient::query()->count() < 15) {
            Patient::factory(15 - Patient::query()->count())->create();
        }

        if (MriRequest::query()->count() < 15) {
            MriRequest::factory(15 - MriRequest::query()->count())->create();
        }

        if (RequestStatusHistory::query()->count() < 15) {
            $requests = MriRequest::query()->latest('id')->take(15 - RequestStatusHistory::query()->count())->get();

            foreach ($requests as $request) {
                RequestStatusHistory::create([
                    'mri_request_id' => $request->id,
                    'old_status' => $request->request_status === MriRequest::STATUS_PENDING ? null : MriRequest::STATUS_PENDING,
                    'new_status' => $request->request_status,
                    'changed_by_user_id' => User::query()->inRandomOrder()->value('id') ?? $admin->id,
                    'change_note' => match ($request->request_status) {
                        MriRequest::STATUS_ACCEPTED => 'تم قبول الطلب وتحديد بيانات الموعد عند الحاجة.',
                        MriRequest::STATUS_REJECTED => 'تم رفض الطلب لسبب إداري أو طبي.',
                        MriRequest::STATUS_DONE => 'تم تنفيذ صورة الرنين وإغلاق الطلب.',
                        MriRequest::STATUS_CANCELLED => 'تم إلغاء الطلب بناءً على المراجعة.',
                        default => 'تم تسجيل الطلب وإضافته إلى قائمة الانتظار.',
                    },
                ]);
            }
        }
    }
}
