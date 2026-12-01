<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('electricity_payments', function (Blueprint $table) {
            $table->unique('meter_token');
        });
    }

    public function down(): void
    {
        Schema::table('electricity_payments', function (Blueprint $table) {
            $table->dropUnique(['meter_token']);
        });
    }
};
