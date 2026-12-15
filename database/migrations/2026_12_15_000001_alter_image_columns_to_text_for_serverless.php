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
        Schema::table('members', function (Blueprint $table) {
            $table->text('avatar')->nullable()->change();
        });

        Schema::table('duty_logs', function (Blueprint $table) {
            $table->text('proof_image')->nullable()->change();
        });

        Schema::table('mbg_duty_logs', function (Blueprint $table) {
            $table->text('proof_image')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('avatar')->nullable()->change();
        });

        Schema::table('duty_logs', function (Blueprint $table) {
            $table->string('proof_image')->nullable()->change();
        });

        Schema::table('mbg_duty_logs', function (Blueprint $table) {
            $table->string('proof_image')->nullable()->change();
        });
    }
};
