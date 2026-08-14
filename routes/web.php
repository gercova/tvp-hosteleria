<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InformeController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/login/pin', [LoginController::class, 'loginPin'])->name('login.pin');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Mesas
    Route::get('/mesas', [MesaController::class, 'index'])->name('mesas.index');
    Route::post('/mesas', [MesaController::class, 'store'])->name('mesas.store');
    Route::put('/mesas/{mesa}', [MesaController::class, 'update'])->name('mesas.update');
    Route::delete('/mesas/{mesa}', [MesaController::class, 'destroy'])->name('mesas.destroy');
    Route::get('/salones', [MesaController::class, 'salones'])->name('salones.index');
    Route::post('/salones', [MesaController::class, 'storeSalon'])->name('salones.store');

    // Comandas
    Route::get('/comandas', [ComandaController::class, 'index'])->name('comandas.index');
    Route::post('/comandas/mesa/{mesa}/abrir', [ComandaController::class, 'abrir'])->name('comandas.abrir');
    Route::get('/comandas/{comanda}', [ComandaController::class, 'show'])->name('comandas.show');
    Route::post('/comandas/{comanda}/item', [ComandaController::class, 'agregarItem'])->name('comandas.item');
    Route::delete('/comandas/item/{item}', [ComandaController::class, 'quitarItem'])->name('comandas.item.delete');
    Route::post('/comandas/{comanda}/enviar', [ComandaController::class, 'enviarCocina'])->name('comandas.enviar');
    Route::post('/comandas/{comanda}/cobrar', [ComandaController::class, 'cobrar'])->name('comandas.cobrar');
    Route::get('/comandas/{comanda}/ticket', [ComandaController::class, 'ticket'])->name('comandas.ticket');
    Route::get('/cocina', [ComandaController::class, 'cocina'])->name('cocina');
    Route::post('/cocina/item/{item}/listo', [ComandaController::class, 'marcarListo'])->name('cocina.listo');

    // Productos
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
    Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
    Route::get('/productos/{producto}/editar', [ProductoController::class, 'edit'])->name('productos.edit');
    Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
    Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

    // Categorias
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');

    // Caja
    Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
    Route::post('/caja/abrir', [CajaController::class, 'abrir'])->name('caja.abrir');
    Route::post('/caja/{caja}/cerrar', [CajaController::class, 'cerrar'])->name('caja.cerrar');
    Route::post('/caja/{caja}/movimiento', [CajaController::class, 'movimiento'])->name('caja.movimiento');
    Route::get('/caja/{caja}', [CajaController::class, 'show'])->name('caja.show');

    // Informes
    Route::get('/informes', [InformeController::class, 'index'])->name('informes.index');

    // Solo admin / gerente
    Route::middleware('role:admin,gerente')->group(function () {
        Route::get('/configuracion', [ConfiguracionController::class, 'index'])->name('configuracion.index');
        Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');

        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

        // Backup
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/crear', [BackupController::class, 'crear'])->name('backup.crear');
        Route::get('/backup/{backup}/descargar', [BackupController::class, 'descargar'])->name('backup.descargar');
        Route::post('/backup/{backup}/restaurar', [BackupController::class, 'restaurar'])->name('backup.restaurar');
        Route::post('/backup/restaurar-upload', [BackupController::class, 'restaurarUpload'])->name('backup.restaurarUpload');
        Route::delete('/backup/{backup}', [BackupController::class, 'destroy'])->name('backup.destroy');
        Route::post('/backup/reset', [BackupController::class, 'reset'])->name('backup.reset');
    });
});
