<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user_avatars') || ! Schema::hasColumn('user_avatars', 'data')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            DB::statement('ALTER TABLE user_avatars ALTER COLUMN data TYPE TEXT');
        } elseif ($driver === 'mysql') {
            DB::statement('ALTER TABLE user_avatars MODIFY data LONGTEXT NOT NULL');
        }
    }

    public function down(): void
    {
        //
    }
};
