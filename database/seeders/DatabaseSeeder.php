<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Esta línea es la que "activa" tu código de admin
        $this->call(AdminUserSeeder::class);
    }
}