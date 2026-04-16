<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Mesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservaController extends Controller
{
    // ── GET /api/reservas ─────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Reserva::with(['cliente', 'mesa']);

        // Filtros opcionales por query string
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('fecha')) {
            $query->whereDate('fecha', $request->fecha);
        }

        $reservas = $query->orderBy('fecha')->orderBy('hora')->get();

        // Transformar al formato que espera el frontend React
        return response()->json($reservas->map(fn($r) => $this->formatear($r)));
    }

    // ── POST /api/reservas ────────────────────────────────────────────────────
    public function store(Request $request)
    {
        // 1. Validar campos requeridos
        $datos = $request->validate([
            'nombre'    => 'required|string|max:100',
            'telefono'  => 'required|string|max:20',
            'fecha'     => 'required|date|after_or_equal:today',
            'hora'      => 'required|date_format:H:i',
            'personas'  => 'required|integer|min:1|max:20',
            'ocasion'   => 'nullable|string|max:100',
            'notas'     => 'nullable|string|max:500',
            'mesa_nombre' => 'nullable|string|max:20',   // ej: "Mesa 5"
        ]);

        return DB::transaction(function () use ($datos) {

            // 2. Buscar o crear el cliente por teléfono
            $cliente = Cliente::firstOrCreate(
                ['telefono' => $datos['telefono']],
                ['nombre'   => $datos['nombre']]
            );

            // 3. Determinar qué mesa asignar
            $mesaNombre = $datos['mesa_nombre'] ?? null;
            $mesa = $this->resolverMesa($mesaNombre, $datos['fecha'], $datos['hora']);

            if (!$mesa) {
                return response()->json([
                    'message' => 'No hay mesas disponibles para esa fecha y hora.'
                ], 422);
            }

            // 4. Crear la reserva
            $reserva = Reserva::create([
                'cliente_id' => $cliente->id,
                'mesa_id'    => $mesa->id,
                'fecha'      => $datos['fecha'],
                'hora'       => $datos['hora'],
                'personas'   => $datos['personas'],
                'ocasion'    => $datos['ocasion'] ?? null,
                'notas'      => $datos['notas'] ?? null,
                'estado'     => 'pendiente',
                'es_nueva'   => true,
            ]);

            // 5. Recalcular etiqueta del cliente
            $cliente->recalcularEtiqueta();

            return response()->json($this->formatear($reserva->load(['cliente', 'mesa'])), 201);
        });
    }

    // ── GET /api/reservas/{id} ────────────────────────────────────────────────
    public function show(string $id)
    {
        $reserva = Reserva::with(['cliente', 'mesa'])->findOrFail($id);
        return response()->json($this->formatear($reserva));
    }

    // ── PATCH /api/reservas/{id}/estado ──────────────────────────────────────
    public function cambiarEstado(Request $request, string $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,confirmada,cancelada',
        ]);

        $reserva = Reserva::findOrFail($id);
        $reserva->update(['estado' => $request->estado]);

        return response()->json($this->formatear($reserva->load(['cliente', 'mesa'])));
    }

    // ── PATCH /api/reservas/{id}/fecha ────────────────────────────────────────
    public function editarFecha(Request $request, string $id)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora'  => 'required|date_format:H:i',
        ]);

        $reserva = Reserva::findOrFail($id);
        $reserva->update([
            'fecha' => $request->fecha,
            'hora'  => $request->hora,
        ]);

        return response()->json($this->formatear($reserva->load(['cliente', 'mesa'])));
    }

    // ── DELETE /api/reservas/{id} ─────────────────────────────────────────────
    public function destroy(string $id)
    {
        $reserva = Reserva::findOrFail($id);
        $clienteId = $reserva->cliente_id;
        $reserva->delete();

        // Recalcular etiqueta del cliente tras eliminar la reserva
        $cliente = Cliente::find($clienteId);
        if ($cliente) {
            $cliente->recalcularEtiqueta();
        }

        return response()->json(['message' => 'Reserva eliminada correctamente.']);
    }

    // ── GET /api/reservas/mesas-estado?fecha=&hora= ───────────────────────────
    // Devuelve el estado visual de cada mesa para una fecha+hora dada
    public function estadoMesas(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora'  => 'required|date_format:H:i',
        ]);

        $mesas = Mesa::all();

        // Reservas activas para esa franja
        $reservasActivas = Reserva::with('cliente')
            ->where('fecha', $request->fecha)
            ->where('hora',  $request->hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->get()
            ->keyBy('mesa_id');

        $resultado = [];
        foreach ($mesas as $mesa) {
            $reserva = $reservasActivas->get($mesa->id);
            $resultado[$mesa->nombre] = [
                'estado'   => $reserva
                    ? ($reserva->estado === 'confirmada' ? 'ocupada' : 'pendiente')
                    : 'libre',
                'reserva'  => $reserva ? [
                    'nombre'   => $reserva->cliente->nombre,
                    'personas' => $reserva->personas,
                ] : null,
            ];
        }

        return response()->json($resultado);
    }

    // ── Helper: formatear reserva para el frontend ────────────────────────────
    private function formatear(Reserva $r): array
    {
        return [
            'id'       => $r->id,
            'nombre'   => $r->cliente->nombre,
            'telefono' => $r->cliente->telefono,
            'fecha'    => $r->fecha->format('Y-m-d'),
            'hora'     => $r->hora,
            'personas' => $r->personas,
            'mesa'     => $r->mesa->nombre,
            'estado'   => $r->estado,
            'nota'     => $r->ocasion ?? $r->notas ?? '',
            'esNueva'  => (bool) $r->es_nueva,
        ];
    }

    // ── Helper: encontrar mesa disponible ────────────────────────────────────
    private function resolverMesa(?string $mesaNombre, string $fecha, string $hora): ?Mesa
    {
        // IDs de mesas ya ocupadas en esa franja
        $ocupadas = Reserva::where('fecha', $fecha)
            ->where('hora', $hora)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->pluck('mesa_id');

        // Si el cliente pidió una mesa específica y está libre, usarla
        if ($mesaNombre) {
            $mesa = Mesa::where('nombre', $mesaNombre)->first();
            if ($mesa && !$ocupadas->contains($mesa->id)) {
                return $mesa;
            }
        }

        // Si no, asignar la primera libre
        return Mesa::whereNotIn('id', $ocupadas)
                   ->where('estado', '!=', 'inactiva')
                   ->orderBy('id')
                   ->first();
    }
}
