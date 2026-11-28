<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->string('visit_type')->default('studi_banding');
            $table->string('institution_name');
            $table->string('institution_category');
            $table->string('pic_name');
            $table->string('pic_phone');
            $table->integer('participant_count')->default(1);
            $table->foreignId('topic_id')->nullable()->constrained('topics');
            $table->string('target_person_or_unit')->nullable();
            $table->text('purpose_notes')->nullable();
            $table->foreignId('visit_session_id')->constrained('visit_sessions');
            $table->date('visit_date');
            $table->string('proposal_pdf_path')->nullable();
            $table->string('badge_code')->nullable();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('checked_out_at')->nullable();
            $table->string('status')->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['visit_date', 'visit_session_id', 'status']);
            $table->index(['visit_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_bookings');
    }
};
