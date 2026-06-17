<?php

namespace App\Http\Controllers;

use App\Models\Esp32;
use Illuminate\Http\Request;
use App\Http\Requests\Esp32Request;

class Esp32Controller extends Controller
{
    public function index()
    {
        $esp32 = Esp32::all();

        if ($esp32->isEmpty()) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'No existen dispositivos ESP32'
            ], 404);
        }

        return response()->json(
            $esp32,
            200
        );
    }

    public function store(Esp32Request $request)
    {
        $esp32 = Esp32::create($request->all());

        return response()->json($esp32, 201);
    }

    public function show($id)
    {
        $esp32 = Esp32::find($id);

        if (!$esp32) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'ESP32 no encontrado'
            ], 404);
        }

        return response()->json(
            $esp32,
            200
        );
    }

    public function update(Esp32Request $request, $id)
    {
        $esp32 = Esp32::find($id);

        if (!$esp32) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'ESP32 no encontrado'
            ], 404);
        }

        $esp32->update($request->all());

        return response()->json($esp32, 200);
    }

    public function destroy($id)
    {
        $esp32 = Esp32::find($id);

        if (!$esp32) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'ESP32 no encontrado'
            ], 404);
        }

        $esp32->delete();

        return response()->json([
            'mensaje' => 'ESP32 eliminado'
        ], 200);
    }
}