<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class SegundoUsuarioApiSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'editor@clase.test';
        $user = User::where('email', $email)->first() ?? new User;

        if (User::where('username', 'editor')->where('email', '!=', $email)->exists()) {
            throw new RuntimeException('El usuario editor ya pertenece a otra cuenta; revise los datos antes de continuar.');
        }

        $user->name = 'Editor de practica';
        $user->email = $email;
        $user->username = 'editor';
        $user->password = Hash::make('12345678');
        $user->save();
    }
}
