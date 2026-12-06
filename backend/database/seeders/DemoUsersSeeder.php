<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'demo@tickets.local'],
            ['name' => 'Demo Client', 'password' => Hash::make('demo1234'), 'role' => 'client']
        );

        User::updateOrCreate(
            ['email' => 'support@tickets.local'],
            ['name' => 'Demo Support', 'password' => Hash::make('demo1234'), 'role' => 'support']
        );
    }
}
