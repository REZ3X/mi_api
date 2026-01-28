<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            [
                'id' => '00000000-0000-4000-8000-000000000001',
                'name' => 'Admin',
                'username' => 'admin',
                'password' => Hash::make('secret'),
            ]
        );
        User::factory()->count(2)->create();
    }
}
