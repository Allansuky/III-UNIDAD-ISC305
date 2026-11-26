<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function store(Request $request)
    {
        $datos = $request->validate([
            'dni' => ['required', 'string', 'regex:/^[0-9]{13}$/D', 'unique:personas,dni'],
            'nombre' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);

        $persona = new Persona();
        $persona->dni = $datos['dni'];
        $persona->nombre = $datos['nombre'];
        $persona->fecha_nacimiento = $datos['fecha_nacimiento'];
        $persona->save();

        return response()->json($persona, 201);
    }

    public function update(Request $request, int $id)
    {
        $persona = Persona::findOrFail($id);
        $datos = $request->validate([
            'dni' => ['required', 'string', 'regex:/^[0-9]{13}$/D', Rule::unique('personas', 'dni')->ignore($persona)],
            'nombre' => ['required', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);

        $persona->dni = $datos['dni'];
        $persona->nombre = $datos['nombre'];
        $persona->fecha_nacimiento = $datos['fecha_nacimiento'];
        $persona->save();

        return response()->json($persona);
    }

    public function destroy(int $id)
    {
        $persona = Persona::findOrFail($id);
        $persona->delete();

        return response()->noContent();
    }
}
