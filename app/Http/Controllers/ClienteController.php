<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // ── GET /api/clientes ─────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Cliente::withCount('reservas')
                        ->with('reservas');

        if ($request->filled('etiqueta')) {
            $query->where('etiqueta', $request->etiqueta);
        }

        if ($request->filled('busqueda')) {
            $b = $request->busqueda;
            $query->where(fn($q) =>
                $q->where('nombre', 'like', "%{$b}%")
                  ->orWhere('telefono', 'like', "%{$b}%")
            );
        }

        $clientes = $query->orderByDesc('reservas_count')->get();

        return response()->json($clientes->map(fn($c) => $this->formatear($c)));
    }

    // ── GET /api/clientes/{id} ────────────────────────────────────────────────
    public function show(string $id)
    {
        $cliente = Cliente::with(['reservas.mesa'])->findOrFail($id);
        return response()->json($this->formatear($cliente));
    }

    // ── Helper ────────────────────────────────────────────────────────────────
    private function formatear(Cliente $c): array
    {
        $reservas     = $c->reservas;
        $confirmadas  = $reservas->where('estado', 'confirmada')->count();
        $canceladas   = $reservas->where('estado', 'cancelada')->count();
        $ultimaFecha  = $reservas->sortByDesc('fecha')->first()?->fecha?->format('Y-m-d');

        return [
            'id'          => $c->id,
            'nombre'      => $c->nombre,
            'telefono'    => $c->telefono,
            'email'       => $c->email,
            'etiqueta'    => $c->etiqueta,
            'total'       => $reservas->count(),
            'confirmadas' => $confirmadas,
            'canceladas'  => $canceladas,
            'ultimaFecha' => $ultimaFecha,
            'reservas'    => $reservas->map(fn($r) => [
                'id'      => $r->id,
                'fecha'   => $r->fecha->format('Y-m-d'),
                'hora'    => $r->hora,
                'mesa'    => $r->mesa->nombre ?? '—',
                'estado'  => $r->estado,
                'nota'    => $r->ocasion ?? $r->notas ?? '',
            ])->sortByDesc('fecha')->values()->toArray(),
        ];
    }
}
