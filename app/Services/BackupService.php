<?php

namespace App\Services;

use App\Models\Backup;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BackupService
{
    public function rutaDirectorio(): string
    {
        $dir = storage_path('app/backups');
        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0775, true);
        }
        return $dir;
    }

    public function rutaArchivo(string $nombre): string
    {
        return $this->rutaDirectorio().DIRECTORY_SEPARATOR.$nombre;
    }

    public function crear(?User $user = null, ?string $observaciones = null): Backup
    {
        $timestamp = now()->format('Ymd_His');
        $nombre    = 'tpv_backup_'.$timestamp.'.sql';
        $ruta      = $this->rutaArchivo($nombre);

        $this->volcarBaseDatos($ruta);

        return Backup::create([
            'user_id'       => $user?->id,
            'nombre'        => 'Backup '.now()->format('d/m/Y H:i'),
            'archivo'       => $nombre,
            'tamano'        => filesize($ruta) ?: 0,
            'tipo'          => 'manual',
            'observaciones' => $observaciones,
        ]);
    }

    public function eliminar(Backup $backup): void
    {
        $ruta = $this->rutaArchivo($backup->archivo);
        if (file_exists($ruta)) unlink($ruta);
        $backup->delete();
    }

    public function restaurar(Backup $backup): void
    {
        $ruta = $this->rutaArchivo($backup->archivo);
        if (!file_exists($ruta)) {
            throw new \RuntimeException('Archivo de backup no encontrado.');
        }
        $this->importarSql($ruta);
    }

    public function restaurarDesdeArchivo(UploadedFile $archivo, User $user): void
    {
        $nombre = 'restore_'.now()->format('Ymd_His').'_'.Str::random(6).'.sql';
        $archivo->move($this->rutaDirectorio(), $nombre);
        $ruta = $this->rutaArchivo($nombre);

        $this->importarSql($ruta);

        Backup::create([
            'user_id'       => $user->id,
            'nombre'        => 'Restore subido '.now()->format('d/m/Y H:i'),
            'archivo'       => $nombre,
            'tamano'        => filesize($ruta) ?: 0,
            'tipo'          => 'manual',
            'observaciones' => 'Subido por el usuario para restauracion.',
        ]);
    }

    public function resetear(User $admin): void
    {
        Artisan::call('migrate:fresh', ['--force' => true, '--seed' => true]);
    }

    private function volcarBaseDatos(string $ruta): void
    {
        $tablas = DB::select('SHOW TABLES');
        $dbName = DB::getDatabaseName();
        $key    = 'Tables_in_'.$dbName;

        $sql = "-- TPV Hosteleria Backup\n";
        $sql .= "-- Fecha: ".now()->toDateTimeString()."\n";
        $sql .= "-- Base de datos: $dbName\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $sql .= "SET NAMES utf8mb4;\n\n";

        foreach ($tablas as $t) {
            $tabla = $t->$key;
            $createRow = (array) DB::select("SHOW CREATE TABLE `$tabla`")[0];
            $createSql = $createRow['Create Table'] ?? array_values($createRow)[1] ?? '';

            $sql .= "DROP TABLE IF EXISTS `$tabla`;\n";
            $sql .= $createSql.";\n\n";

            $filas = DB::table($tabla)->get();
            if ($filas->isNotEmpty()) {
                $cols = array_keys((array) $filas->first());
                $colSql = '`'.implode('`,`',$cols).'`';
                foreach ($filas as $fila) {
                    $vals = [];
                    foreach ((array) $fila as $v) {
                        if (is_null($v)) {
                            $vals[] = 'NULL';
                        } elseif (is_numeric($v) && !is_string($v)) {
                            $vals[] = $v;
                        } else {
                            $vals[] = "'".addslashes((string) $v)."'";
                        }
                    }
                    $sql .= "INSERT INTO `$tabla` ($colSql) VALUES (".implode(',', $vals).");\n";
                }
                $sql .= "\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        file_put_contents($ruta, $sql);
    }

    private function importarSql(string $ruta): void
    {
        $contenido = file_get_contents($ruta);
        if ($contenido === false) {
            throw new \RuntimeException('No se pudo leer el archivo SQL.');
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Limpiar comentarios y dividir por ;
        $contenido = preg_replace('/^--.*$/m', '', $contenido);
        $statements = preg_split('/;\s*\R/', $contenido);

        foreach ($statements as $sql) {
            $sql = trim($sql);
            if ($sql === '' || str_starts_with($sql, '--')) continue;
            try {
                DB::unprepared($sql);
            } catch (\Throwable $e) {
                // Continuar con la siguiente sentencia
            }
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
