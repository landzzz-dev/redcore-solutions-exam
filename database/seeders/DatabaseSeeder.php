<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        \App\Models\User::create([
            'full_name' => 'Root',
            'email_address' => 'root@example.com',
            'nominated_password' => Hash::make('adminadmin'),
            'confirmed_password' => Hash::make('adminadmin'),
            'role_id' => 1
        ]);

        \App\Models\Role::insert([
            [
                'role_name' => 'Admin',
                'description' => 'Administrator'
            ],
            [
                'role_name' => 'User',
                'description' => 'User '
            ],
        ]);
    }
}
