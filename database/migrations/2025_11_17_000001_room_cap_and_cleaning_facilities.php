<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->unsignedTinyInteger('max_occupants')->default(2)->after('allow_multiple_occupants');
        });

        Schema::table('cleaning_schedules', function (Blueprint $table) {
            $table->string('facility')->default('room')->after('room_id');
        });

        Schema::table('cleaning_completions', function (Blueprint $table) {
            $table->string('facility')->default('room')->after('room_id');
        });
    }

    public function down(): void
    {
        Schema::table('cleaning_completions', fn (Blueprint $table) => $table->dropColumn('facility'));
        Schema::table('cleaning_schedules', fn (Blueprint $table) => $table->dropColumn('facility'));
        Schema::table('rooms', fn (Blueprint $table) => $table->dropColumn('max_occupants'));
    }
};