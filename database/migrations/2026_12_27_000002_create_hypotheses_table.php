<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hypotheses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('title');
            $table->text('description');
            $table->boolean('is_note')->default(false);
            $table->unsignedTinyInteger('processor_tier')->default(0);
            $table->string('processor_spec')->nullable();
            $table->unsignedSmallInteger('ram_gb')->default(0);
            $table->string('ram_spec')->nullable();
            $table->unsignedSmallInteger('storage_gb')->default(0);
            $table->string('storage_spec')->nullable();
            $table->unsignedTinyInteger('gpu_tier')->default(0);
            $table->string('gpu_spec')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hypotheses');
    }
};
