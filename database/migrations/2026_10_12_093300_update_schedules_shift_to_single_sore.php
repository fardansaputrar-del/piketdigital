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
        // Delete any Pagi schedule if the member already has a Sore schedule on the same day
        $duplicates = DB::table('schedules as s1')
            ->join('schedules as s2', function ($join) {
                $join->on('s1.member_id', '=', 's2.member_id')
                    ->on('s1.day_of_week', '=', 's2.day_of_week');
            })
            ->where('s1.shift', '=', 'Pagi')
            ->where('s2.shift', '=', 'Sore')
            ->pluck('s1.id');

        if ($duplicates->isNotEmpty()) {
            DB::table('schedules')->whereIn('id', $duplicates)->delete();
        }

        // Convert all remaining Pagi shifts to Sore
        DB::table('schedules')->where('shift', 'Pagi')->update(['shift' => 'Sore']);

        Schema::table('schedules', function (Blueprint $table) {
            $table->string('shift')->default('Sore')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('shift')->default('Pagi')->change();
        });
    }
};
