<?php

namespace Database\Seeders;

use App\Models\User; 
use illuminate\Database\Console\Seeds\WithoutModelEvents;   
use Illuminate\Database\Seeder;


use Illuminate\Support\Facades\Hash; 

class UserSeeder extends Seeder
{
   
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'status' => 'active',
            'role' => 'admin',
            'password' => Hash::make('admin') 
        ]);

        User::create([
            'name' => 'staff',
            'email' => 'staff@gmail.com',
            'status' => 'active',
            'role' => 'staff',
            'password' => Hash::make('staff') 
        ]);
    }
}