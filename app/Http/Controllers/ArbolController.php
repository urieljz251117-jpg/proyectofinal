<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArbolController extends Controller
{
    public function index()
    {
        // Datos de ejemplo, sin utilizar MySQL
        $arboles = [
            (object) [
                'nombre' => 'Caoba',
                'cantidad' => 10,
                'ubicacion' => 'CBTA 35',
                'fecha' => '2026-11-20',
                'descripcion' => 'Plantación de árboles para mejorar las áreas verdes.',
                'foto' => null
            ],
            (object) [
                'nombre' => 'Cedro',
                'cantidad' => 15,
                'ubicacion' => 'Jardín escolar',
                'fecha' => '2026-11-22',
                'descripcion' => 'Actividad de reforestación escolar.',
                'foto' => null
            ]
        ];

        $total = collect($arboles)->sum('cantidad');

        return view('inicio', compact('arboles', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'cantidad' => 'required|integer|min:1',
            'ubicacion' => 'required|string|max:150',
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string|max:1000',
            'foto' => 'nullable|image|max:2048'
        ]);

        return redirect('/')
            ->with('success', 'Formulario recibido. Esta versión de demostración no guarda registros permanentemente.');
    }
}
