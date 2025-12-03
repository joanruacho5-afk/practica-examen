<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cantante;
use Illuminate\Http\Request;

class CantanteController extends Controller
{
    // GET /api/cantantes/
    public function readAll()
    {
        return Cantante::where('activo_cantante', true)->with('canciones')->get();
    }

    // POST /api/cantantes/create
    public function create(Request $request)
    {
        $request->validate([
            'nombre_artistico' => 'required|unique:cantantes',
            'fecha_nac' => 'required|date',
        ]);

        $cantante = Cantante::create([
            'nombre_artistico' => $request->nombre_artistico,
            'fecha_nac' => $request->fecha_nacimiento,
            'activo_cantante' => true
        ]);

        return response()->json($cantante, 201);
    }

    // GET /api/cantantes/{id}
    public function readOne($id)
    {
        return Cantante::with('canciones')->findOrFail($id);
    }

    // PUT /api/cantantes/update/{id}
    public function update(Request $request, $id)
    {
        $cantante = Cantante::findOrFail($id);

        $cantante->update($request->only([
            'nombre_artistico',
            'fecha_nac',
            'activo_cantante'
        ]));

        return response()->json($cantante);
    }

    // DELETE /api/cantantes/{id}/deactivate
    public function delete($id)
    {
        $cantante = Cantante::findOrFail($id);
        $cantante->update(['activo_cantante' => false]);

        return response()->json(['message' => 'Cantante desactivado']);
    }
}
