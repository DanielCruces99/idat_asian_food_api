<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    // ── GET /api/reportes/reservas ────────────────────────────────────────────
    // Datos para los gráficos del módulo Reportes
    public function reservas(Request $request)
    {
        $request->validate([
            'periodo' => 'nullable|in:7d,30d,todo',
        ]);

        $query = Reserva::query();

        if ($request->periodo === '7d') {
            $query->where('fecha', '>=', now()->subDays(7)->toDateString());
        } elseif ($request->periodo === '30d') {
            $query->where('fecha', '>=', now()->subDays(30)->toDateString());
        }

        $reservas = $query->with('mesa')->get();

        // KPIs
        $total       = $reservas->count();
        $confirmadas = $reservas->where('estado', 'confirmada')->count();
        $pendientes  = $reservas->where('estado', 'pendiente')->count();
        $canceladas  = $reservas->where('estado', 'cancelada')->count();
        $tasaConf    = $total ? round(($confirmadas / $total) * 100) : 0;
        $avgPersonas = $total
            ? round($reservas->avg('personas'), 1)
            : 0;

        // Reservas por fecha
        $porFecha = $reservas
            ->groupBy(fn($r) => $r->fecha->format('Y-m-d'))
            ->map(fn($g, $fecha) => ['fecha' => substr($fecha, 5), 'total' => $g->count()])
            ->sortKeys()
            ->values();

        // Horas pico
        $porHora = $reservas
            ->groupBy('hora')
            ->map(fn($g, $hora) => ['hora' => $hora, 'reservas' => $g->count()])
            ->sortKeys()
            ->values();

        // Mesas más solicitadas (top 8)
        $porMesa = $reservas
            ->groupBy(fn($r) => $r->mesa->nombre)
            ->map(fn($g, $mesa) => [
                'mesa'     => str_replace('Mesa ', 'M', $mesa),
                'reservas' => $g->count(),
            ])
            ->sortByDesc('reservas')
            ->take(8)
            ->values();

        // Ocasiones
        $porOcasion = $reservas
            ->groupBy(fn($r) => trim($r->ocasion ?: 'Sin ocasión'))
            ->map(fn($g, $name) => ['name' => $name, 'value' => $g->count()])
            ->sortByDesc('value')
            ->take(6)
            ->values();

        // Estados para dona
        $estadosDona = collect([
            ['name' => 'Confirmada', 'value' => $confirmadas],
            ['name' => 'Pendiente',  'value' => $pendientes],
            ['name' => 'Cancelada',  'value' => $canceladas],
        ])->filter(fn($d) => $d['value'] > 0)->values();

        return response()->json([
            'kpis' => compact(
                'total', 'confirmadas', 'pendientes',
                'canceladas', 'tasaConf', 'avgPersonas'
            ),
            'porFecha'    => $porFecha,
            'porHora'     => $porHora,
            'porMesa'     => $porMesa,
            'porOcasion'  => $porOcasion,
            'estadosDona' => $estadosDona,
        ]);
    }
}
