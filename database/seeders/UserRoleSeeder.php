<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('user_roles')->insert([
            ['name' => 'superadmin', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'actor', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'director', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
