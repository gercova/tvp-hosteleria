<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::orderBy('name')->paginate(20);
        return view('usuarios.index', compact('usuarios'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email'],
            'password' => ['required','string','min:6'],
            'rol' => ['required','in:admin,gerente,cajero,camarero,cocina'],
            'pin' => ['nullable','string','max:8'],
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['activo'] = true;
        User::create($data);
        return back()->with('ok','Usuario creado.');
    }

    public function update(Request $request, User $usuario)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email,'.$usuario->id],
            'password' => ['nullable','string','min:6'],
            'rol' => ['required','in:admin,gerente,cajero,camarero,cocina'],
            'pin' => ['nullable','string','max:8'],
            'activo' => ['nullable','boolean'],
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['activo'] = $request->boolean('activo');
        $usuario->update($data);
        return back()->with('ok','Usuario actualizado.');
    }

    public function destroy(User $usuario)
    {
        $usuario->update(['activo' => false]);
        return back()->with('ok','Usuario desactivado.');
    }
}
