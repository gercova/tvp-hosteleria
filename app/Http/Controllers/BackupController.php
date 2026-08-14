<?php

namespace App\Http\Controllers;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupController extends Controller
{
    public function __construct(private BackupService $service) {}

    public function index()
    {
        $backups = Backup::with('user')->latest()->paginate(15);
        return view('backup.index', compact('backups'));
    }

    public function crear(Request $request)
    {
        $request->validate([
            'observaciones' => ['nullable','string','max:500'],
        ]);

        $backup = $this->service->crear(
            $request->user(),
            $request->input('observaciones')
        );

        return back()->with('ok','Copia de seguridad creada: '.$backup->nombre);
    }

    public function descargar(Backup $backup)
    {
        $path = $this->service->rutaArchivo($backup->archivo);
        if (!file_exists($path)) {
            return back()->withErrors(['archivo' => 'El archivo no existe.']);
        }
        return response()->download($path);
    }

    public function restaurar(Request $request, Backup $backup)
    {
        $request->validate(['confirmacion' => ['required','in:RESTAURAR']]);
        $this->service->restaurar($backup);
        return redirect()->route('backup.index')->with('ok','Sistema restaurado desde la copia '.$backup->nombre);
    }

    public function restaurarUpload(Request $request)
    {
        $request->validate([
            'archivo' => ['required','file','mimes:sql,zip,gz','max:512000'],
            'confirmacion' => ['required','in:RESTAURAR'],
        ]);

        $this->service->restaurarDesdeArchivo($request->file('archivo'), $request->user());
        return redirect()->route('backup.index')->with('ok','Sistema restaurado desde el archivo subido.');
    }

    public function destroy(Backup $backup)
    {
        $this->service->eliminar($backup);
        return back()->with('ok','Backup eliminado.');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'confirmacion' => ['required','in:RESETEAR'],
            'password' => ['required','current_password'],
        ]);

        // Hacer backup automatico antes de resetear
        $this->service->crear($request->user(), 'Backup automatico previo a reset');

        $this->service->resetear($request->user());

        auth()->logout();
        return redirect()->route('login')->with('ok','Sistema reseteado. Inicia sesion con admin@tpv.local / admin123');
    }
}
