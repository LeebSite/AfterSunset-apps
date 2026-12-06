<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Database yang sudah ter-seed berisi role 'Admin', sementara route,
     * middleware, dan layout memakai 'Administrator'. Rename barisnya
     * supaya admin yang sudah ada tidak terkunci (403).
     */
    public function up(): void
    {
        DB::table('role')->where('name', 'Admin')->update(['name' => 'Administrator']);
    }

    public function down(): void
    {
        DB::table('role')->where('name', 'Administrator')->update(['name' => 'Admin']);
    }
};
