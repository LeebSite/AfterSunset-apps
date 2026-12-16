<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Driver session database Laravel membaca tabel "sessions",
     * sedangkan migrasi lama membuat tabel "session".
     */
    public function up(): void
    {
        if (Schema::hasTable('session') && ! Schema::hasTable('sessions')) {
            Schema::rename('session', 'sessions');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sessions') && ! Schema::hasTable('session')) {
            Schema::rename('sessions', 'session');
        }
    }
};
