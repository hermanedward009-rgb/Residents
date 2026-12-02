<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('internet_payments', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('payment_date');
            $table->text('admin_notes')->nullable()->after('status');
            $table->foreignId('verified_by')->nullable()->after('admin_notes')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });

        if (Schema::hasTable('internet_payments')) {
            DB::table('internet_payments')->update(['status' => 'verified']);
        }
    }

    public function down(): void
    {
        Schema::table('internet_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn(['status', 'admin_notes', 'verified_at']);
        });
    }
};