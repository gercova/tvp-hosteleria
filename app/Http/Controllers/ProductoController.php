<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $q = Producto::query()->with('categoria');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $q->where(function($w) use ($buscar) {
                $w->where('nombre','like',"%$buscar%")
                  ->orWhere('codigo','like',"%$buscar%")
                  ->orWhere('codigo_barras','like',"%$buscar%");
            });
        }
        if ($request->filled('categoria_id')) {
            $q->where('categoria_id', $request->categoria_id);
        }

        $productos  = $q->orderBy('nombre')->paginate(20)->withQueryString();
        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.index', compact('productos','categorias'));
    }

    public function create()
    {
        $categorias = Categoria::where('activa',true)->orderBy('nombre')->get();
        $proveedores = Proveedor::where('activo',true)->orderBy('nombre')->get();
        return view('productos.form', compact('categorias','proveedores'));
    }

    public function store(Request $request)
    {
        $data = $this->validar($request);
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('productos','public');
        }
        Producto::create($data);
        return redirect()->route('productos.index')->with('ok','Producto creado.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::where('activa',true)->orderBy('nombre')->get();
        $proveedores = Proveedor::where('activo',true)->orderBy('nombre')->get();
        return view('productos.form', compact('producto','categorias','proveedores'));
    }

    public function update(Request $request, Producto $producto)
    {
        $data = $this->validar($request, $producto);
        if ($request->hasFile('imagen')) {
            if ($producto->imagen && Storage::disk('public')->exists($producto->imagen)) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos','public');
        }
        $producto->update($data);
        return redirect()->route('productos.index')->with('ok','Producto actualizado.');
    }

    public function destroy(Producto $producto)
    {
        $producto->update(['disponible' => false]);
        return back()->with('ok','Producto desactivado.');
    }

    private function validar(Request $request, ?Producto $producto = null): array
    {
        return $request->validate([
            'categoria_id' => ['required','exists:categorias,id'],
            'proveedor_id' => ['nullable','exists:proveedores,id'],
            'codigo' => ['required','string','max:50','unique:productos,codigo,'.($producto->id ?? 'NULL')],
            'codigo_barras' => ['nullable','string','max:50'],
            'nombre' => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'precio' => ['required','numeric','min:0'],
            'precio_compra' => ['nullable','numeric','min:0'],
            'iva' => ['required','numeric','min:0','max:100'],
            'controla_stock' => ['nullable','boolean'],
            'stock' => ['nullable','numeric'],
            'stock_minimo' => ['nullable','numeric'],
            'unidad_medida' => ['nullable','string','max:20'],
            'enviar_cocina' => ['nullable','boolean'],
            'disponible' => ['nullable','boolean'],
            'destacado' => ['nullable','boolean'],
        ]);
    }
}
