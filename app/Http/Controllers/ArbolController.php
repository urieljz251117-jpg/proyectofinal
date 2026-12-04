<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arbol;

class ArbolController extends Controller
{
    public function index()
    {
        $arboles = Arbol::latest()->get();
        $total = Arbol::sum('cantidad');

        return view('inicio', compact('arboles', 'total'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'cantidad' => 'required|integer|min:1',
            'ubicacion' => 'required|string|max:150',
            'fecha' => 'required|date',
            'descripcion' => 'nullable|string|max:1000',
            'foto' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')
                ->store('reforestacion', 'public');
        }

        Arbol::create($datos);

        return redirect('/')
            ->with('success', '¡Registro guardado correctamente!');
    }
}