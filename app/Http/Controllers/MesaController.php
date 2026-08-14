<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Salon;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    public function index(Request $request)
    {
        $salones = Salon::where('activo', true)->with(['mesas' => function($q){
            $q->where('activa', true)->orderBy('numero');
        }])->orderBy('orden')->get();

        $salonActual = $request->get('salon') ? Salon::find($request->get('salon')) : $salones->first();

        return view('mesas.index', compact('salones','salonActual'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'salon_id' => ['required','exists:salones,id'],
            'numero' => ['required','string','max:20'],
            'nombre' => ['nullable','string','max:255'],
            'capacidad' => ['required','integer','min:1','max:50'],
            'forma' => ['nullable','in:rectangulo,circulo,cuadrado'],
        ]);
        Mesa::create($data + ['estado' => 'libre', 'activa' => true]);
        return back()->with('ok','Mesa creada.');
    }

    public function update(Request $request, Mesa $mesa)
    {
        $data = $request->validate([
            'nombre' => ['nullable','string','max:255'],
            'capacidad' => ['nullable','integer','min:1','max:50'],
            'estado' => ['nullable','in:libre,ocupada,reservada,cuenta,fuera_servicio'],
            'pos_x' => ['nullable','integer'],
            'pos_y' => ['nullable','integer'],
            'forma' => ['nullable','in:rectangulo,circulo,cuadrado'],
        ]);
        $mesa->update($data);

        if ($request->wantsJson()) return response()->json(['ok' => true, 'mesa' => $mesa]);
        return back()->with('ok','Mesa actualizada.');
    }

    public function destroy(Mesa $mesa)
    {
        $mesa->update(['activa' => false]);
        return back()->with('ok','Mesa desactivada.');
    }

    public function salones()
    {
        $salones = Salon::orderBy('orden')->get();
        return view('mesas.salones', compact('salones'));
    }

    public function storeSalon(Request $request)
    {
        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'descripcion' => ['nullable','string','max:255'],
            'color' => ['nullable','string','max:20'],
            'orden' => ['nullable','integer'],
        ]);
        Salon::create($data + ['activo' => true]);
        return back()->with('ok','Salon creado.');
    }
}
