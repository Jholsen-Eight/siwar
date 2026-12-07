<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\GastoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\VentaController;
use App\Models\Gasto;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('inicio', [
            'ventasHoy'        => Venta::whereDate('created_at', today())->sum('total'),
            'pedidosActivos'   => Pedido::whereIn('estado', ['pendiente', 'en_proceso', 'listo'])->count(),
            'saldosPendientes' => Pedido::where('estado', '!=', 'cancelado')->sum('saldo'),
            'gastosHoy'        => Gasto::whereDate('fecha', today())->sum('monto'),
            'stockBajo'        => Producto::where('stock', '<=', 10)->count(),
        ]);
    })->name('inicio');

    Route::resource('clientes', ClienteController::class);
    Route::resource('servicios', ServicioController::class)->except(['show']);
    Route::resource('productos', ProductoController::class)->except(['show']);
    Route::resource('pedidos', PedidoController::class)->except(['show']);
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::middleware('rol:admin')->group(function () {
        Route::resource('gastos', GastoController::class)->only(['index', 'create', 'store', 'destroy']);
    });
});