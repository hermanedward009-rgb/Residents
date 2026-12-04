<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('electricity_settings', function (Blueprint $table) {
            $table->unsignedSmallInteger('round_number')->default(1)->after('id');
        });

        Schema::create('electricity_round_archives', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('round_number')->unique();
            $table->foreignId('electricity_setting_id')->nullable()->constrained('electricity_settings')->nullOnDelete();
            $table->longText('pdf_data')->nullable();
            $table->decimal('total_collected', 12, 2)->default(0);
            $table->unsignedInteger('resident_count')->default(0);
            $table->boolean('all_residents_paid')->default(false);
            $table->timestamp('finalized_at');
            $table->foreignId('finalized_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electricity_round_archives');

        Schema::table('electricity_settings', function (Blueprint $table) {
            $table->dropColumn('round_number');
        });
    }
};
