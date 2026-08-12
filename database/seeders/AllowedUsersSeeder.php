<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AllowedUsersSeeder extends Seeder
{
    /**
     * Edit this list to control exactly who can log in with a real
     * account and access the app. Anyone not in this list (and not
     * using the demo login) will be blocked by the EnsureUserIsAllowed
     * middleware even if they successfully register.
     */
    protected array $allowedUsers = [
        [
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => '12345678',
        ],
        [
            'name' => 'Monty', 
            'email' => 'monty@mail.com', 
            'password' => '12345678'
        ],
        // Add more real, selected users here:
        // [
        //     'name' => 'Jane Doe',
        //     'email' => 'jane@example.com',
        //     'password' => 'some-strong-password',
        // ],
    ];

    public function run(): void
    {
        foreach ($this->allowedUsers as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make($u['password']),
                    'email_verified_at' => now(),
                    'is_allowed' => true,
                ]
            );
        }
    }
}
