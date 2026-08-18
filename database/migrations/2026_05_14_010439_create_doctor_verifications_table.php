<?php

use App\Enums\DoctorVerificationStatus;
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
        Schema::create('doctor_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('legal_name');
            $table->string('mdcn_number')->unique();
            $table->string('specialty');
            $table->string('experience_years');
            $table->string('nma_number')->nullable();
            $table->string('hospital_name');
            $table->string('state');
            $table->string('lga');
            $table->text('hospital_address');
            $table->string('license_file_path');
            $table->string('id_file_path');
            $table->string('status')->default(DoctorVerificationStatus::Pending->value);
            $table->text('rejection_reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_verifications');
    }
};
