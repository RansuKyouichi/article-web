<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::firstOrCreate(
            ['email' => 'admin@ams.test'],
            [
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'password' => 'Admin@12345',
            ]
        );
    }
}
