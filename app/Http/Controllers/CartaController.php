<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use App\Models\Insumo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CartaController extends Controller
{
    // ── GET /api/carta ────────────────────────────────────────────────────────
    // Devuelve todos los platos con sus insumos, agrupados por categoría
    public function index(Request $request)
    {
        $query = Plato::with(['categoria', 'insumos']);

        if ($request->filled('categoria')) {
            $query->whereHas('categoria', fn($q) =>
                $q->where('nombre', $request->categoria)
            );
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        return response()->json(
            $query->get()->map(fn($p) => $this->formatearPlato($p))
        );
    }

    // ── GET /api/carta/{id} ───────────────────────────────────────────────────
    public function show(string $id)
    {
        $plato = Plato::with(['categoria', 'insumos'])->findOrFail($id);
        return response()->json($this->formatearPlato($plato));
    }

    // ── POST /api/carta ───────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $datos = $request->validate([
            'categoria'          => 'required|string|max:60',
            'nombre'             => 'required|string|max:100',
            'emoji'              => 'nullable|string|max:10',
            'descripcion'        => 'nullable|string',
            'precio'             => 'required|numeric|min:0',
            'tiempo_preparacion' => 'nullable|string|max:20',
            'insumos'            => 'nullable|array',
            'insumos.*.nombre'   => 'required|string|max:100',
            'insumos.*.disponible' => 'boolean',
        ]);

        $categoria = Categoria::firstOrCreate(['nombre' => $datos['categoria']]);

        $plato = Plato::create([
            'categoria_id'       => $categoria->id,
            'nombre'             => $datos['nombre'],
            'emoji'              => $datos['emoji'] ?? null,
            'descripcion'        => $datos['descripcion'] ?? null,
            'precio'             => $datos['precio'],
            'tiempo_preparacion' => $datos['tiempo_preparacion'] ?? null,
            'estado'             => 'disponible',
        ]);

        foreach ($datos['insumos'] ?? [] as $ins) {
            Insumo::create([
                'plato_id'   => $plato->id,
                'nombre'     => $ins['nombre'],
                'disponible' => $ins['disponible'] ?? true,
            ]);
        }

        $plato->recalcularEstado();

        return response()->json($this->formatearPlato($plato->load(['categoria', 'insumos'])), 201);
    }

    // ── PATCH /api/carta/{platoId}/insumos/{insumoNombre} ─────────────────────
    // Activa/desactiva un insumo específico de un plato
    public function toggleInsumo(Request $request, string $platoId, string $insumoNombre)
    {
        $plato  = Plato::with('insumos')->findOrFail($platoId);
        $insumo = $plato->insumos()->where('nombre', $insumoNombre)->firstOrFail();

        $insumo->update(['disponible' => !$insumo->disponible]);

        // Recalcular estado del plato automáticamente
        $plato->recalcularEstado();

        return response()->json($this->formatearPlato($plato->fresh(['categoria', 'insumos'])));
    }

    // ── DELETE /api/carta/{id} ────────────────────────────────────────────────
    public function destroy(string $id)
    {
        Plato::findOrFail($id)->delete();
        return response()->json(['message' => 'Plato eliminado.']);
    }

    // ── Helper ────────────────────────────────────────────────────────────────
    private function formatearPlato(Plato $p): array
    {
        return [
            'id'         => $p->id,
            'categoria'  => $p->categoria->nombre,
            'emoji'      => $p->emoji,
            'nombre'     => $p->nombre,
            'descripcion'=> $p->descripcion,
            'precio'     => 'S/ ' . number_format($p->precio, 2),
            'tiempo'     => $p->tiempo_preparacion,
            'estado'     => $p->estado,
            'insumos'    => $p->insumos->map(fn($i) => [
                'nombre'     => $i->nombre,
                'disponible' => (bool) $i->disponible,
            ])->values()->toArray(),
        ];
    }
}
