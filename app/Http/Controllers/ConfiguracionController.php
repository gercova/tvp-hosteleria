<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $empresa = Empresa::actual();
        return view('configuracion.index', compact('empresa'));
    }

    public function update(Request $request)
    {
        $empresa = Empresa::actual();

        $data = $request->validate([
            'nombre' => ['required','string','max:255'],
            'razon_social' => ['nullable','string','max:255'],
            'nif_cif' => ['nullable','string','max:30'],
            'direccion' => ['nullable','string','max:255'],
            'localidad' => ['nullable','string','max:255'],
            'provincia' => ['nullable','string','max:255'],
            'codigo_postal' => ['nullable','string','max:10'],
            'pais' => ['nullable','string','max:50'],
            'telefono' => ['nullable','string','max:30'],
            'email' => ['nullable','email','max:255'],
            'web' => ['nullable','string','max:255'],
            'moneda' => ['required','string','max:10'],
            'simbolo_moneda' => ['required','string','max:5'],
            'posicion_simbolo' => ['required','in:antes,despues'],
            'separador_decimales' => ['required','string','max:2'],
            'separador_miles' => ['required','string','max:2'],
            'num_decimales' => ['required','integer','min:0','max:4'],
            'iva_general' => ['required','numeric','min:0','max:100'],
            'iva_reducido' => ['required','numeric','min:0','max:100'],
            'iva_superreducido' => ['required','numeric','min:0','max:100'],
            'formato_ticket' => ['nullable','string','max:30'],
            'cabecera_ticket' => ['nullable','string'],
            'pie_ticket' => ['nullable','string'],
            'zona_horaria' => ['required','string','max:50'],
            'cobrar_servicio' => ['nullable','boolean'],
            'porcentaje_servicio' => ['nullable','numeric','min:0','max:100'],
        ]);

        $data['cobrar_servicio']  = $request->boolean('cobrar_servicio');

        if ($request->hasFile('logo')) {
            if ($empresa->logo && Storage::disk('public')->exists($empresa->logo)) {
                Storage::disk('public')->delete($empresa->logo);
            }
            $data['logo'] = $request->file('logo')->store('empresa', 'public');
        }

        $empresa->update($data);

        return redirect()->route('configuracion.index')->with('ok','Configuracion actualizada correctamente.');
    }
}
