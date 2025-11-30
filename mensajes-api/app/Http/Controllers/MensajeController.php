<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\Request;

class MensajeController extends Controller
{
    public function index()
    {
        $mensajes = Mensaje::orderBy('created_at', 'asc')->get();
        return response()->json($mensajes);
    }

    public function store(Request $request)
    {
        $mensaje = Mensaje::create([
            'usuario' => $request->usuario,
            'texto' => $request->texto
        ]);

        return response()->json($mensaje, 201);
    }
}
