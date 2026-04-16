<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\CartaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ReporteController;

/*
|--------------------------------------------------------------------------
| API Routes — IDAT Asian Food
|--------------------------------------------------------------------------
|
| Prefijo base: /api  (configurado en AppServiceProvider)
|
| Rutas públicas  → accesibles sin autenticación (clientes)
| Rutas privadas  → requieren sesión de admin
|
*/

// ── RUTA DE PRUEBA ──────────────────────────────────────────────────────────
Route::get('/ping', fn() => response()->json(['status' => 'API funcionando ✓']));

// ────────────────────────────────────────────────────────────────────────────
// PÚBLICAS — usan los clientes del restaurante
// ────────────────────────────────────────────────────────────────────────────

// Carta (solo lectura pública)
Route::get('/carta',              [CartaController::class, 'index']);
Route::get('/carta/{id}',         [CartaController::class, 'show']);

// Mesas — disponibilidad para el formulario de reserva
Route::get('/mesas',                         [MesaController::class,  'index']);
Route::get('/reservas/mesas-estado',         [ReservaController::class, 'estadoMesas']);

// Reservas — crear nueva reserva (formulario público)
Route::post('/reservas',                     [ReservaController::class, 'store']);

// Auth — login/logout del panel admin
Route::post('/auth/login',                   [AuthController::class, 'login']);
Route::post('/auth/logout',                  [AuthController::class, 'logout']);
Route::get('/auth/me',                       [AuthController::class, 'me']);

// ────────────────────────────────────────────────────────────────────────────
// PRIVADAS — solo accede el panel de administración
// ────────────────────────────────────────────────────────────────────────────
Route::middleware('auth.admin')->group(function () {

    // ── Reservas (admin) ────────────────────────────────────────────────────
    Route::get   ('/reservas',                  [ReservaController::class, 'index']);
    Route::get   ('/reservas/{id}',             [ReservaController::class, 'show']);
    Route::patch ('/reservas/{id}/estado',      [ReservaController::class, 'cambiarEstado']);
    Route::patch ('/reservas/{id}/fecha',       [ReservaController::class, 'editarFecha']);
    Route::delete('/reservas/{id}',             [ReservaController::class, 'destroy']);

    // ── Pedidos ─────────────────────────────────────────────────────────────
    Route::get   ('/pedidos',                   [PedidoController::class, 'index']);
    Route::post  ('/pedidos',                   [PedidoController::class, 'store']);
    Route::patch ('/pedidos/{id}/estado',       [PedidoController::class, 'cambiarEstado']);
    Route::delete('/pedidos/{id}',              [PedidoController::class, 'destroy']);

    // ── Carta (gestión admin) ───────────────────────────────────────────────
    Route::post  ('/carta',                                     [CartaController::class, 'store']);
    Route::patch ('/carta/{platoId}/insumos/{insumoNombre}',    [CartaController::class, 'toggleInsumo']);
    Route::delete('/carta/{id}',                                [CartaController::class, 'destroy']);

    // ── Mesas ───────────────────────────────────────────────────────────────
    Route::post  ('/mesas',                     [MesaController::class, 'store']);
    Route::patch ('/mesas/{id}/estado',         [MesaController::class, 'cambiarEstado']);
    Route::delete('/mesas/{id}',                [MesaController::class, 'destroy']);

    // ── Clientes ────────────────────────────────────────────────────────────
    Route::get   ('/clientes',                  [ClienteController::class, 'index']);
    Route::get   ('/clientes/{id}',             [ClienteController::class, 'show']);

    // ── Reportes ────────────────────────────────────────────────────────────
    Route::get   ('/reportes/reservas',         [ReporteController::class, 'reservas']);
});
