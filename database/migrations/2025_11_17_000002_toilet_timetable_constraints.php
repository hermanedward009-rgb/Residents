<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cleaning_schedules', function (Blueprint $table) {
            $table->unsignedSmallInteger('sort_order')->default(0)->after('notes');
        });

        try {
            Schema::table('cleaning_schedules', function (Blueprint $table) {
                $table->dropUnique(['room_id', 'day_of_week']);
            });
        } catch (\Throwable) {
            // Already dropped or different index name.
        }
    }

    public function down(): void
    {
        Schema::table('cleaning_schedules', function (Blueprint $table) {
            $table->dropColumn('sort_order');
            $table->unique(['room_id', 'day_of_week']);
        });
    }
};