<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'staff1@example.com'],
            ['name' => 'テスト担当者1','password' => Hash::make('password1234'),]
        );

        User::firstOrCreate(
            ['email' => 'staff2@example.com'],
            ['name' => 'テスト担当者2','password' => Hash::make('password1234'),]
        );

        User::firstOrCreate(
            ['email' => 'staff3@example.com'],
            ['name' => 'テスト担当者3','password' => Hash::make('password1234'),]
        );
    }
}
