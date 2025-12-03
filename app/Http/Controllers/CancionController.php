<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cancion;
use Illuminate\Http\Request;

class CancionController extends Controller
{
    // GET /api/canciones/
    public function readAll()
    {
        return Cancion::where('activo_cancions', true)->with('cantante')->get();
    }

    // POST /api/canciones/create
    public function create(Request $request)
    {
        $request->validate([
            'nombre' => 'required|unique:cancions',
            'cantante_id' => 'required|exists:cantantes,id',
            'duracion' => 'required|integer',
        ]);

        $cancion = Cancion::create([
            'nombre' => $request->nombre,
            'cantante_id' => $request->cantante_id,
            'duracion' => $request->duracion,
            'activo_cancions' => true
        ]);

        return response()->json($cancion, 201);
    }

    // GET /api/canciones/{id}
    public function readOne($id)
    {
        return Cancion::with('cantante')->findOrFail($id);
    }

    // PUT /api/canciones/update/{id}
    public function update(Request $request, $id)
    {
        $cancion = Cancion::findOrFail($id);

        $cancion->update($request->only([
            'nombre',
            'cantante_id',
            'duracion',
            'activo_cancions'
        ]));

        return response()->json($cancion);
    }

    // DELETE /api/canciones/{id}/deactivate
    public function delete($id)
    {
        $cancion = Cancion::findOrFail($id);
        $cancion->update(['activo_cancions' => false]);

        return response()->json(['message' => 'Canción desactivada']);
    }
}
