<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('topic_location_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')->constrained('topics')->onDelete('cascade');
            $table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
            $table->integer('step_order');
            $table->timestamps();

            $table->unique(['topic_id', 'step_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topic_location_routes');
    }
};
