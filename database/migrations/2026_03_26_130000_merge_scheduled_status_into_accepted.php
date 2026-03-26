<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('mri_requests')
            ->where('request_status', 'scheduled')
            ->update([
                'request_status' => 'accepted',
            ]);

        DB::table('request_status_histories')
            ->where('old_status', 'scheduled')
            ->update([
                'old_status' => 'accepted',
            ]);

        DB::table('request_status_histories')
            ->where('new_status', 'scheduled')
            ->update([
                'new_status' => 'accepted',
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left blank because historical "scheduled" records
        // are merged into "accepted" as part of simplifying the workflow.
    }
};
