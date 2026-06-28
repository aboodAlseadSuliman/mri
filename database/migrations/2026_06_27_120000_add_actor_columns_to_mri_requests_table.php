<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mri_requests', function (Blueprint $table) {
            $table->foreignId('accepted_by_user_id')
                ->nullable()
                ->after('accepted_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('done_by_user_id')
                ->nullable()
                ->after('done_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mri_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('accepted_by_user_id');
            $table->dropConstrainedForeignId('done_by_user_id');
        });
    }
};
