<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // এখানে তোমার Seeder গুলো কল করতে হবে
        $this->call([
            UserRoleSeeder::class,
        ]);
    }
}
