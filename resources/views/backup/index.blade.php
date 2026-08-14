@extends('layouts.app')
@section('title','Backup & Restore')
@section('header','Copias de seguridad y restauracion')
@section('subheader','Protege la informacion de tu negocio')

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="card card-body bg-gradient-to-br from-emerald-600 to-emerald-800 text-white">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-2xl">📦</div>
            <div>
                <div class="text-xs uppercase tracking-wider text-emerald-100 font-semibold">Crear copia</div>
                <div class="font-bold">Backup manual</div>
            </div>
        </div>
        <p class="text-sm text-emerald-100 mb-4">Genera un volcado completo de la base de datos en este momento.</p>
        <form method="POST" action="{{ route('backup.crear') }}">
            @csrf
            <input type="text" name="observaciones" placeholder="Observaciones (opcional)" class="input bg-white/15 border-white/20 text-white placeholder-emerald-200 mb-3">
            <button class="w-full bg-white text-emerald-700 hover:bg-emerald-50 font-semibold py-2.5 rounded-xl">⬇️ Crear backup ahora</button>
        </form>
    </div>

    <div class="card card-body bg-gradient-to-br from-blue-600 to-blue-800 text-white">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-2xl">📤</div>
            <div>
                <div class="text-xs uppercase tracking-wider text-blue-100 font-semibold">Restaurar</div>
                <div class="font-bold">Desde archivo SQL</div>
            </div>
        </div>
        <p class="text-sm text-blue-100 mb-4">Sube un archivo .sql para restaurar la base de datos.</p>
        <form method="POST" action="{{ route('backup.restaurarUpload') }}" enctype="multipart/form-data"
              onsubmit="return confirm('ATENCION: Esto sustituira todos los datos actuales. Has hecho backup?');">
            @csrf
            <input type="file" name="archivo" accept=".sql,.zip,.gz" required class="text-sm w-full mb-2 text-blue-50">
            <input type="text" name="confirmacion" placeholder="Escribe RESTAURAR para confirmar" required class="input bg-white/15 border-white/20 text-white placeholder-blue-200 mb-3">
            <button class="w-full bg-white text-blue-700 hover:bg-blue-50 font-semibold py-2.5 rounded-xl">⬆️ Restaurar sistema</button>
        </form>
    </div>

    <div class="card card-body bg-gradient-to-br from-rose-600 to-rose-800 text-white">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-11 h-11 rounded-xl bg-white/15 flex items-center justify-center text-2xl">⚠️</div>
            <div>
                <div class="text-xs uppercase tracking-wider text-rose-100 font-semibold">Reset</div>
                <div class="font-bold">Empresa nueva</div>
            </div>
        </div>
        <p class="text-sm text-rose-100 mb-4">Borra todos los datos para empezar de cero. Se hace backup automatico.</p>
        <form method="POST" action="{{ route('backup.reset') }}"
              onsubmit="return confirm('⚠️ PELIGRO: TODOS los datos seran eliminados.\\n\\n¿Continuar?');">
            @csrf
            <input type="password" name="password" placeholder="Tu contrasena" required class="input bg-white/15 border-white/20 text-white placeholder-rose-200 mb-2">
            <input type="text" name="confirmacion" placeholder="Escribe RESETEAR para confirmar" required class="input bg-white/15 border-white/20 text-white placeholder-rose-200 mb-3">
            <button class="w-full bg-white text-rose-700 hover:bg-rose-50 font-semibold py-2.5 rounded-xl">🗑️ Resetear sistema</button>
        </form>
    </div>
</div>

<div class="card">
    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h3 class="font-semibold">Copias de seguridad disponibles</h3>
            <p class="text-xs text-slate-500">Mantenemos todas las copias hasta que las elimines</p>
        </div>
        <span class="badge-info">{{ $backups->total() }} copia(s)</span>
    </div>
    <table class="table-tpv">
        <thead><tr><th>Nombre</th><th>Fecha</th><th>Tipo</th><th>Tamano</th><th>Usuario</th><th>Observaciones</th><th class="text-right">Acciones</th></tr></thead>
        <tbody>
            @forelse($backups as $b)
                <tr>
                    <td class="font-medium">{{ $b->nombre }}<div class="text-xs text-slate-500 font-mono">{{ $b->archivo }}</div></td>
                    <td>{{ $b->created_at->format('d/m/Y H:i') }}</td>
                    <td><span class="badge-{{ $b->tipo === 'manual' ? 'info' : 'warning' }} capitalize">{{ $b->tipo }}</span></td>
                    <td>{{ $b->tamanoHumano() }}</td>
                    <td>{{ $b->user?->name ?? '—' }}</td>
                    <td class="text-xs text-slate-500 max-w-xs truncate">{{ $b->observaciones }}</td>
                    <td class="text-right">
                        <div class="inline-flex gap-1">
                            <a href="{{ route('backup.descargar', $b) }}" class="btn-secondary py-1 px-2 text-xs">⬇️ Descargar</a>
                            <form method="POST" action="{{ route('backup.restaurar', $b) }}" class="inline"
                                  onsubmit="if(!confirm('Restaurar desde esta copia? Los datos actuales se sustituiran.')) return false; this.confirmacion.value='RESTAURAR';">
                                @csrf
                                <input type="hidden" name="confirmacion">
                                <button class="btn-secondary py-1 px-2 text-xs">↻ Restaurar</button>
                            </form>
                            <form method="POST" action="{{ route('backup.destroy', $b) }}" class="inline" onsubmit="return confirm('Eliminar este backup definitivamente?');">
                                @csrf @method('DELETE')
                                <button class="btn-secondary py-1 px-2 text-xs text-rose-600">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-slate-400 py-12">
                    <div class="text-4xl mb-2">📦</div>
                    <div>Sin copias de seguridad todavia</div>
                    <div class="text-xs mt-1">Crea la primera copia con el boton superior</div>
                </td></tr>
            @endforelse
        </tbody>
    </table>
    @if($backups->hasPages())<div class="p-4 border-t border-slate-100">{{ $backups->links() }}</div>@endif
</div>
@endsection
