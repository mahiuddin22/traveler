<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@traveler.test'],
            [
                'name' => 'Traveler Admin',
                'username' => 'admin',
                'password_hash' => 'password',
                'phone' => '+8801700000001',
                'whatsapp_number' => '+8801700000001',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'arafat@traveler.test'],
            [
                'name' => 'Arafat Rahman',
                'username' => 'arafat',
                'password_hash' => 'password',
                'phone' => '+8801700000002',
                'whatsapp_number' => '+8801700000002',
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'nadia@traveler.test'],
            [
                'name' => 'Nadia Karim',
                'username' => 'nadia',
                'password_hash' => 'password',
                'phone' => '+8801700000003',
                'whatsapp_number' => '+8801700000003',
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ]
        );
    }
}
