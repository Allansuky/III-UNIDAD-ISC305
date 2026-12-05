<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PersonaController;
Route::get('/hola', function () {
return response()->json([
'mensaje' => 'Hola mundo desde mi API Laravel',
'asignatura' => 'ISC-305 Programación Web',
]);
});
Route::post('/login', [AuthController::class, 'login'])
->middleware('throttle:6,1');
Route::middleware(['auth:sanctum', 'throttle:60,1'])
->group(function () {
Route::get('/me', [AuthController::class, 'me']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/personas', [PersonaController::class, 'index']);
Route::get('/personas/papelera', [PersonaController::class, 'papelera']);
Route::get('/personas/{id}', [PersonaController::class, 'show'])
->whereNumber('id');
Route::post('/personas', [PersonaController::class, 'store']);
Route::put('/personas/{id}', [PersonaController::class, 'update'])
->whereNumber('id');
Route::delete('/personas/{id}', [PersonaController::class, 'destroy'])
->whereNumber('id');
Route::post('/personas/{id}/restaurar', [PersonaController::class, 'restaurar'])
->whereNumber('id');
});
