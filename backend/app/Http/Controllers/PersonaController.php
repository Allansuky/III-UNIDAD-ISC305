<?php

namespace App\Http\Controllers;

use App\Models\Persona;

class PersonaController extends Controller
{
    public function index()
    {
        return response()->json(Persona::orderBy('id')->get());
    }

    public function show(int $id)
    {
        return response()->json(Persona::findOrFail($id));
    }
}
