<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('profile_photo_uploads')->default(0)->after('profile_picture');
        });

        Schema::table('electricity_payments', function (Blueprint $table) {
            $table->string('receipt_mime_type', 64)->nullable()->after('receipt_path');
            $table->longText('receipt_data')->nullable()->after('receipt_mime_type');
        });

        if (Schema::hasTable('user_avatars')) {
            DB::table('users')
                ->whereIn('id', function ($query): void {
                    $query->select('user_id')->from('user_avatars');
                })
                ->update(['profile_photo_uploads' => 1]);
        }
    }

    public function down(): void
    {
        Schema::table('electricity_payments', function (Blueprint $table) {
            $table->dropColumn(['receipt_mime_type', 'receipt_data']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile_photo_uploads');
        });
    }
};
