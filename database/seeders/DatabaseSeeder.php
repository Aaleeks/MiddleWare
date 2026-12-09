<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@resort.test'],
            [
                'name' => 'Administrador Resort',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'age' => 35,
            ]
        );

        User::updateOrCreate(
            ['email' => 'adulto@resort.test'],
            [
                'name' => 'Cliente Adulto',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'age' => 25,
            ]
        );

        User::updateOrCreate(
            ['email' => 'menor@resort.test'],
            [
                'name' => 'Cliente Menor',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'age' => 16,
            ]
        );
    }
}
