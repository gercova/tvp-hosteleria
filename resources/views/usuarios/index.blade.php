@extends('layouts.app')
@section('title','Usuarios')
@section('header','Usuarios del sistema')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="card lg:col-span-2">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Usuarios</h3></div>
        <table class="table-tpv">
            <thead><tr><th>Usuario</th><th>Email</th><th>Rol</th><th>PIN</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($usuarios as $u)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 to-brand-700 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($u->name,0,1)) }}
                                </div>
                                <span class="font-medium">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="text-slate-600">{{ $u->email }}</td>
                        <td><span class="badge-info capitalize">{{ $u->rol }}</span></td>
                        <td class="font-mono">{{ $u->pin ?? '—' }}</td>
                        <td>
                            @if($u->activo)<span class="badge-success">Activo</span>
                            @else<span class="badge-gray">Inactivo</span>@endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($usuarios->hasPages())<div class="p-4 border-t border-slate-100">{{ $usuarios->links() }}</div>@endif
    </div>

    <div class="card">
        <div class="p-5 border-b border-slate-100"><h3 class="font-semibold">Nuevo usuario</h3></div>
        <form method="POST" action="{{ route('usuarios.store') }}" class="p-5 space-y-3">
            @csrf
            <div><label class="label">Nombre *</label><input type="text" name="name" required class="input"></div>
            <div><label class="label">Email *</label><input type="email" name="email" required class="input"></div>
            <div><label class="label">Contrasena *</label><input type="password" name="password" required class="input" minlength="6"></div>
            <div>
                <label class="label">Rol *</label>
                <select name="rol" required class="input">
                    <option value="camarero">Camarero</option>
                    <option value="cajero">Cajero</option>
                    <option value="cocina">Cocina</option>
                    <option value="gerente">Gerente</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            <div><label class="label">PIN (4-8 digitos)</label><input type="text" name="pin" maxlength="8" class="input"></div>
            <button class="btn-primary w-full">Crear usuario</button>
        </form>
    </div>
</div>
@endsection
