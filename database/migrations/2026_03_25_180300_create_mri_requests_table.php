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
        Schema::create('mri_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mri_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('referring_doctor_name')->nullable();
            $table->foreignId('received_by_user_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('requested_at');
            $table->date('expected_turn_date')->nullable()->index();
            $table->unsignedInteger('expected_turn_number')->nullable();
            $table->string('priority_level')->default('normal');
            $table->string('request_status')->default('pending')->index();
            $table->text('rejection_reason')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('done_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('requested_at');
            $table->index('received_by_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mri_requests');
    }
};
