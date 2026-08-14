<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('productos')->orderBy('orden')->orderBy('nombre')->get();
        return view('categorias.index', compact('categorias'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'color' => ['nullable','string','max:20'],
            'icono' => ['nullable','string','max:50'],
            'orden' => ['nullable','integer'],
            'tipo' => ['nullable','in:comida,bebida,postre,entrante,otro'],
            'enviar_cocina' => ['nullable','boolean'],
        ]);
        $data['enviar_cocina'] = $request->boolean('enviar_cocina');
        Categoria::create($data + ['activa' => true]);
        return back()->with('ok','Categoria creada.');
    }

    public function update(Request $request, Categoria $categoria)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'color' => ['nullable','string','max:20'],
            'icono' => ['nullable','string','max:50'],
            'orden' => ['nullable','integer'],
            'tipo' => ['nullable','in:comida,bebida,postre,entrante,otro'],
            'enviar_cocina' => ['nullable','boolean'],
            'activa' => ['nullable','boolean'],
        ]);
        $data['enviar_cocina'] = $request->boolean('enviar_cocina');
        $data['activa'] = $request->boolean('activa');
        $categoria->update($data);
        return back()->with('ok','Categoria actualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->update(['activa' => false]);
        return back()->with('ok','Categoria desactivada.');
    }
}
