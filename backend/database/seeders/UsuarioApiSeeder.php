<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class UsuarioApiSeeder extends Seeder
{
public function run(): void
{
$user = User::where('email', 'admin@clase.test')->first();
if (!$user) {
$user = new User();
}
$user->name = 'Administrador de practica';
$user->email = 'admin@clase.test';
$user->username = 'admin';
$user->password = Hash::make('12345678');
$user->save();
}
}
