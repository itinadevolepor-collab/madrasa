<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin'],
            [
                'name' => 'Admin User',
                'email' => 'admin',
                'password' => bcrypt('admin 123'),
                'role' => 'admin',
            ]
        );
    }
}
