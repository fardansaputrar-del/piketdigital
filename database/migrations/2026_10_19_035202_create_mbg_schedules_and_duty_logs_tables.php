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
        Schema::create('mbg_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('day_of_week');
            $table->unsignedTinyInteger('slot')->default(1); // 1, 2, or 3
            $table->string('role_name')->default('Petugas MBG');
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['day_of_week', 'slot']);
            $table->unique(['member_id', 'day_of_week']);
        });

        Schema::create('mbg_duty_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mbg_schedule_id')->constrained('mbg_schedules')->cascadeOnDelete();
            $table->date('date');
            $table->string('status')->default('pending'); // pending, completed
            $table->timestamp('completed_at')->nullable();
            $table->string('menu_description')->nullable();
            $table->unsignedInteger('portions_served')->default(50);
            $table->string('proof_image')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['mbg_schedule_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mbg_duty_logs');
        Schema::dropIfExists('mbg_schedules');
    }
};
