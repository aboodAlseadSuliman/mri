<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mri_requests', function (Blueprint $table) {
            $table->time('appointment_time')->nullable()->after('scheduled_at');
        });

        DB::table('mri_requests')
            ->select(['id', 'scheduled_at'])
            ->whereNotNull('scheduled_at')
            ->orderBy('id')
            ->get()
            ->each(function (object $request): void {
                $scheduledAt = Carbon::parse($request->scheduled_at);

                DB::table('mri_requests')
                    ->where('id', $request->id)
                    ->update([
                        'scheduled_at' => $scheduledAt->copy()->startOfDay(),
                        'appointment_time' => $scheduledAt->format('H:i:s'),
                    ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mri_requests', function (Blueprint $table) {
            $table->dropColumn('appointment_time');
        });
    }
};
