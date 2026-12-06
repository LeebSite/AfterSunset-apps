<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run()
    {
        DB::table('role')->insert([
            // Nama role harus sama persis dengan yang dipakai route,
            // middleware, dan layout: 'Administrator', bukan 'Admin'.
            ['name' => 'Administrator'],
            ['name' => 'Kasir'],
        ]);
    }

}
