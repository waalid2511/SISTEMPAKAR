<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('session_code', 32)->unique();
            $table->string('user_name')->nullable();
            $table->boolean('has_recommendation')->default(false);
            $table->string('final_processor')->nullable();
            $table->string('final_ram')->nullable();
            $table->string('final_storage')->nullable();
            $table->string('final_gpu')->nullable();
            $table->json('notes_summary')->nullable();
            $table->json('triggered_rules')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};
