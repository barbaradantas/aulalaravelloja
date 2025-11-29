<?php

namespace Database\Seeders;

use App\Models\User;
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
        // User::factory(10)->create();
        //digite no terminal: php artisan db:seed
        
        User::create([
            'name' => 'João Silva',
            'email' => 'jsilva@gmail.com',
            'password' => Hash::make('password13'),
        ]);
    }
}

