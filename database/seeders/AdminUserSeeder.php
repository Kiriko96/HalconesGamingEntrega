<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Ever Orlando',
            'last_name' => 'Carreon García',
            'nickname'  => 'KirikoAdmin',
            'age'       => 21, 
            'matricula' => '249238',
            'carrera'   => 'Entornos Virtuales y Negocios Digitales',
            'email'     => 'admin@halcones.com',
            'password'  => Hash::make('249238'), 
            'role'      => 'admin', // Restaurado a lo que sí te funcionaba
        ]);
    }
}