<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
public function login(Request $request)
{
$datos = $request->validate([
'username' => ['required', 'string', 'max:50'],
'password' => ['required', 'string'],
]);
$user = User::where('username', $datos['username'])->first();
if (!$user || !Hash::check($datos['password'], $user->password)) {
return response()->json([
'message' => 'Credenciales incorrectas.',
], 401);
}
$token = $user->createToken(
'postman', ['*'], now()->addHours(2)
)->plainTextToken;
return response()->json([
'token_type' => 'Bearer',
'access_token' => $token,
'expires_in' => 7200,
'user' => [
'id' => $user->id,
'name' => $user->name,
'username' => $user->username,
],
], 200);
}
public function me(Request $request)
{
$user = $request->user();
return response()->json([
'id' => $user->id,
'name' => $user->name,
'username' => $user->username,
]);
}

public function logout(Request $request){
$request->user()->currentAccessToken()->delete();
return response()->json([
'message' => 'Token revocado correctamente.',
]);
}
}
