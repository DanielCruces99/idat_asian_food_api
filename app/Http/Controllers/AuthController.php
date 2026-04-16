<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── POST /api/auth/login ──────────────────────────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'usuario'  => 'required|string|max:60',
            'password' => 'required|string|min:4',
        ]);

        // Buscar admin por usuario
        $admin = Admin::where('usuario', $request->usuario)->first();

        // Verificar que exista y que la contraseña sea correcta (bcrypt)
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return response()->json([
                'message' => 'Credenciales incorrectas. Inténtalo de nuevo.'
            ], 401);
        }

        // Generar token de sesión simple (sin Laravel Sanctum por ahora)
        // Guardamos un token aleatorio en la sesión del servidor
        $token = bin2hex(random_bytes(32));

        // Almacenar en sesión (stateful) o devolver como token (stateless)
        // Usamos sesión para que sea sencillo en el contexto del proyecto
        session(['admin_id' => $admin->id, 'admin_token' => $token]);

        return response()->json([
            'message' => 'Login exitoso.',
            'admin'   => [
                'id'     => $admin->id,
                'nombre' => $admin->nombre,
                'usuario'=> $admin->usuario,
                'rol'    => $admin->rol,
            ],
            'token' => $token,
        ]);
    }

    // ── POST /api/auth/logout ─────────────────────────────────────────────────
    public function logout(Request $request)
    {
        session()->forget(['admin_id', 'admin_token']);
        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }

    // ── GET /api/auth/me ──────────────────────────────────────────────────────
    // Verifica si hay una sesión activa y devuelve el admin
    public function me(Request $request)
    {
        $adminId = session('admin_id');

        if (!$adminId) {
            return response()->json(['message' => 'No autenticado.'], 401);
        }

        $admin = Admin::find($adminId);

        if (!$admin) {
            return response()->json(['message' => 'Admin no encontrado.'], 404);
        }

        return response()->json([
            'id'     => $admin->id,
            'nombre' => $admin->nombre,
            'usuario'=> $admin->usuario,
            'rol'    => $admin->rol,
        ]);
    }
}
