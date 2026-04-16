<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use Illuminate\Http\Request;

class MesaController extends Controller
{
    // ── GET /api/mesas ────────────────────────────────────────────────────────
    public function index()
    {
        return response()->json(Mesa::orderBy('id')->get());
    }

    // ── POST /api/mesas ───────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre'    => 'required|string|max:20|unique:mesas,nombre',
            'capacidad' => 'required|integer|min:1|max:20',
            'ubicacion' => 'nullable|string|max:100',
        ]);

        $mesa = Mesa::create([...$datos, 'estado' => 'disponible']);

        return response()->json($mesa, 201);
    }

    // ── PATCH /api/mesas/{id}/estado ──────────────────────────────────────────
    public function cambiarEstado(Request $request, string $id)
    {
        $request->validate([
            'estado' => 'required|in:disponible,ocupada,reservada,inactiva',
        ]);

        $mesa = Mesa::findOrFail($id);
        $mesa->update(['estado' => $request->estado]);

        return response()->json($mesa);
    }

    // ── DELETE /api/mesas/{id} ────────────────────────────────────────────────
    public function destroy(string $id)
    {
        Mesa::findOrFail($id)->delete();
        return response()->json(['message' => 'Mesa eliminada.']);
    }
}
