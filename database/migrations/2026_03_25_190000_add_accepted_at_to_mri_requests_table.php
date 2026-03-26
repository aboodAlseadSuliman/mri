<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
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
            $table->dateTime('accepted_at')->nullable()->after('requested_at');
        });

        DB::table('mri_requests')
            ->whereIn('request_status', ['accepted', 'scheduled', 'done'])
            ->whereNull('accepted_at')
            ->update([
                'accepted_at' => DB::raw('requested_at'),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mri_requests', function (Blueprint $table) {
            $table->dropColumn('accepted_at');
        });
    }
};
