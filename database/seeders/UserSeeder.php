<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'test@test.com'],
            [
                'first_name' => 'test',
                'last_name' => 'test',
                'phone' => '+10000000001',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]
        );
        $admin->syncRoles('admin');

        $user = User::query()->updateOrCreate(
            ['phone' => '+10000000002'],
            [
                'first_name' => 'test1',
                'last_name' => 'test1',
                'email' => null,
                'password' => Hash::make('password'),
            ]
        );
        $user->syncRoles('user');

        User::factory()->count(5)->emailOnly()->create()->each->assignRole('user');
        User::factory()->count(3)->phoneOnly()->create()->each->assignRole('user');
        User::factory()->count(2)->create()->each->assignRole('user');
    }
}
