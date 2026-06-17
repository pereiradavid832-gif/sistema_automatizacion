<?php

namespace App\Http\Controllers;

use App\Models\Acciones;
use Illuminate\Http\Request;
use App\Http\Requests\AccionesRequest;

class AccionesController extends Controller
{
    public function index()
    {
        $acciones = Acciones::all();

        if ($acciones->isEmpty()) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'No existen acciones registradas'
            ], 404);
        }

        return response()->json(
            $acciones,
            200
        );
    }

    public function store(AccionesRequest $request)
    {
        $accion = Acciones::create($request->all());

        return response()->json($accion, 201);
    }

    public function show($id)
    {
        $accion = Acciones::find($id);

        if (!$accion) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Acción no encontrada'
            ], 404);
        }

        return response()->json(
            $accion,
            200
        );
    }

    public function update(AccionesRequest $request, $id)
    {
        $accion = Acciones::find($id);

        if (!$accion) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Acción no encontrada'
            ], 404);
        }

        $accion->update($request->all());

        return response()->json($accion, 200);
    }

    public function destroy($id)
    {
        $accion = Acciones::find($id);

        if (!$accion) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Acción no encontrada'
            ], 404);
        }

        $accion->delete();

        return response()->json([
            'mensaje' => 'Acción eliminada'
        ], 200);
    }
}