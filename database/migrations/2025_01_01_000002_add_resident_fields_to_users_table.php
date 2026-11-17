<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->foreignId('room_id')->nullable()->after('phone')->constrained()->nullOnDelete();
            $table->string('profile_picture')->nullable()->after('room_id');
            $table->string('role')->default('resident')->after('profile_picture');
            $table->string('approval_status')->default('pending')->after('role');
            $table->timestamp('approved_at')->nullable()->after('approval_status');
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'phone', 'room_id', 'profile_picture', 'role',
                'approval_status', 'approved_at', 'approved_by',
            ]);
        });
    }
};