<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoPlato;
use App\Models\Plato;
use App\Models\Mesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    // ── GET /api/pedidos ──────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Pedido::with(['mesa', 'pedidoPlatos.plato']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $pedidos = $query->orderByDesc('created_at')->get();

        return response()->json($pedidos->map(fn($p) => $this->formatear($p)));
    }

    // ── POST /api/pedidos ─────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $datos = $request->validate([
            'mesa_nombre'    => 'required|string|max:20',
            'cliente_nombre' => 'required|string|max:100',
            'platos'         => 'required|array|min:1',
            'platos.*.id'    => 'required|integer|exists:platos,id',
            'platos.*.cantidad' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($datos) {
            $mesa = Mesa::where('nombre', $datos['mesa_nombre'])->firstOrFail();

            // Verificar que todos los platos estén disponibles
            foreach ($datos['platos'] as $item) {
                $plato = Plato::findOrFail($item['id']);
                if ($plato->estado === 'no-disponible') {
                    return response()->json([
                        'message' => "El plato \"{$plato->nombre}\" no está disponible."
                    ], 422);
                }
            }

            // Crear el pedido
            $pedido = Pedido::create([
                'mesa_id'        => $mesa->id,
                'cliente_nombre' => $datos['cliente_nombre'],
                'hora'           => now()->format('H:i'),
                'estado'         => 'en-espera',
                'total'          => 0,
            ]);

            // Insertar líneas del pedido
            foreach ($datos['platos'] as $item) {
                $plato = Plato::findOrFail($item['id']);
                PedidoPlato::create([
                    'pedido_id'       => $pedido->id,
                    'plato_id'        => $plato->id,
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $plato->precio,
                ]);
            }

            // Calcular total
            $pedido->recalcularTotal();

            return response()->json($this->formatear($pedido->load(['mesa', 'pedidoPlatos.plato'])), 201);
        });
    }

    // ── PATCH /api/pedidos/{id}/estado ────────────────────────────────────────
    public function cambiarEstado(Request $request, string $id)
    {
        $request->validate([
            'estado' => 'required|in:en-espera,en-cocina,entregado,cancelado',
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->update(['estado' => $request->estado]);

        return response()->json($this->formatear($pedido->load(['mesa', 'pedidoPlatos.plato'])));
    }

    // ── DELETE /api/pedidos/{id} ──────────────────────────────────────────────
    public function destroy(string $id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->delete();   // cascada elimina pedido_platos
        return response()->json(['message' => 'Pedido eliminado.']);
    }

    // ── Helper: formatear pedido para el frontend ─────────────────────────────
    private function formatear(Pedido $p): array
    {
        return [
            'id'       => $p->id,
            'mesa'     => $p->mesa->nombre,
            'cliente'  => $p->cliente_nombre,
            'hora'     => $p->hora,
            'estado'   => $p->estado,
            'total'    => 'S/ ' . number_format($p->total, 2),
            'platos'   => $p->pedidoPlatos->map(
                fn($pp) => "{$pp->plato->nombre}" . ($pp->cantidad > 1 ? " x{$pp->cantidad}" : '')
            )->values()->toArray(),
        ];
    }
}
