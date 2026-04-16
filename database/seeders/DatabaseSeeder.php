<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. ADMIN ──────────────────────────────────────────────────────────
        DB::table('admins')->insertOrIgnore([
            [
                'usuario'    => 'admin',
                'password'   => Hash::make('admin123'),
                'nombre'     => 'Administrador Principal',
                'rol'        => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ── 2. MESAS (15 mesas, misma config que el frontend) ─────────────────
        $mesas = [
            ['nombre' => 'Mesa 1',  'capacidad' => 6, 'ubicacion' => 'Ventana izquierda'],
            ['nombre' => 'Mesa 2',  'capacidad' => 8, 'ubicacion' => 'Centro del ambiente'],
            ['nombre' => 'Mesa 3',  'capacidad' => 4, 'ubicacion' => 'Terraza'],
            ['nombre' => 'Mesa 4',  'capacidad' => 2, 'ubicacion' => 'Rincón íntimo'],
            ['nombre' => 'Mesa 5',  'capacidad' => 4, 'ubicacion' => 'Terraza'],
            ['nombre' => 'Mesa 6',  'capacidad' => 2, 'ubicacion' => 'Barra'],
            ['nombre' => 'Mesa 7',  'capacidad' => 4, 'ubicacion' => 'Ventana derecha'],
            ['nombre' => 'Mesa 8',  'capacidad' => 6, 'ubicacion' => 'Centro del ambiente'],
            ['nombre' => 'Mesa 9',  'capacidad' => 5, 'ubicacion' => 'Jardín'],
            ['nombre' => 'Mesa 10', 'capacidad' => 4, 'ubicacion' => 'Jardín'],
            ['nombre' => 'Mesa 11', 'capacidad' => 3, 'ubicacion' => 'Planta alta'],
            ['nombre' => 'Mesa 12', 'capacidad' => 2, 'ubicacion' => 'Planta alta'],
            ['nombre' => 'Mesa 13', 'capacidad' => 2, 'ubicacion' => 'Barra'],
            ['nombre' => 'Mesa 14', 'capacidad' => 6, 'ubicacion' => 'Salón privado'],
            ['nombre' => 'Mesa 15', 'capacidad' => 8, 'ubicacion' => 'Salón privado'],
        ];

        foreach ($mesas as $m) {
            DB::table('mesas')->insertOrIgnore([
                ...$m, 'estado' => 'disponible',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        // ── 3. CATEGORÍAS + PLATOS + INSUMOS (igual que CartaContext.jsx) ─────
        $carta = [
            'Entradas' => [
                [
                    'emoji' => '🥟', 'nombre' => 'Gyozas al Vapor',
                    'descripcion' => 'Dumplings rellenos de cerdo y verduras con salsa ponzu',
                    'precio' => 22.00, 'tiempo' => '10 min',
                    'insumos' => [
                        ['nombre' => 'Masa de gyoza',  'disponible' => true],
                        ['nombre' => 'Cerdo molido',   'disponible' => true],
                        ['nombre' => 'Col napa',        'disponible' => true],
                        ['nombre' => 'Salsa ponzu',    'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🍢', 'nombre' => 'Takoyaki',
                    'descripcion' => 'Bolitas de pulpo crujientes con mayonesa japonesa y katsuobushi',
                    'precio' => 24.00, 'tiempo' => '12 min',
                    'insumos' => [
                        ['nombre' => 'Pulpo',           'disponible' => true],
                        ['nombre' => 'Harina takoyaki', 'disponible' => true],
                        ['nombre' => 'Katsuobushi',     'disponible' => false],
                        ['nombre' => 'Mayo japonesa',   'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🥗', 'nombre' => 'Edamame Salteado',
                    'descripcion' => 'Vainas de soja salteadas con sal marina y limón',
                    'precio' => 14.00, 'tiempo' => '5 min',
                    'insumos' => [
                        ['nombre' => 'Edamame',    'disponible' => true],
                        ['nombre' => 'Sal marina', 'disponible' => true],
                        ['nombre' => 'Limón',      'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🍤', 'nombre' => 'Ebi Tempura',
                    'descripcion' => 'Langostinos en tempura ligera con salsa tentsuyu',
                    'precio' => 32.00, 'tiempo' => '15 min',
                    'insumos' => [
                        ['nombre' => 'Langostinos',    'disponible' => false],
                        ['nombre' => 'Harina tempura', 'disponible' => false],
                        ['nombre' => 'Salsa tentsuyu', 'disponible' => true],
                    ],
                ],
            ],
            'Sopas/Ramen' => [
                [
                    'emoji' => '🍜', 'nombre' => 'Ramen Tonkotsu',
                    'descripcion' => 'Caldo cremoso de hueso de cerdo, chashu, huevo y nori',
                    'precio' => 38.00, 'tiempo' => '20 min',
                    'insumos' => [
                        ['nombre' => 'Caldo tonkotsu',  'disponible' => true],
                        ['nombre' => 'Fideos ramen',    'disponible' => true],
                        ['nombre' => 'Chashu de cerdo', 'disponible' => true],
                        ['nombre' => 'Huevo marinado',  'disponible' => true],
                        ['nombre' => 'Nori',            'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🍵', 'nombre' => 'Ramen Shoyu',
                    'descripcion' => 'Caldo claro de soya con pollo, bambú y cebollín',
                    'precio' => 34.00, 'tiempo' => '18 min',
                    'insumos' => [
                        ['nombre' => 'Caldo shoyu',     'disponible' => true],
                        ['nombre' => 'Fideos ramen',    'disponible' => true],
                        ['nombre' => 'Pollo chashu',    'disponible' => false],
                        ['nombre' => 'Brotes de bambú', 'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🥣', 'nombre' => 'Miso Ramen',
                    'descripcion' => 'Base de miso blanco con maíz, mantequilla y carne molida',
                    'precio' => 36.00, 'tiempo' => '18 min',
                    'insumos' => [
                        ['nombre' => 'Pasta miso',   'disponible' => true],
                        ['nombre' => 'Fideos ramen', 'disponible' => true],
                        ['nombre' => 'Maíz dulce',   'disponible' => true],
                        ['nombre' => 'Mantequilla',  'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🍲', 'nombre' => 'Sopa Miso',
                    'descripcion' => 'Sopa tradicional con tofu sedoso, alga wakame y cebollín',
                    'precio' => 18.00, 'tiempo' => '8 min',
                    'insumos' => [
                        ['nombre' => 'Pasta miso',   'disponible' => true],
                        ['nombre' => 'Tofu sedoso',  'disponible' => true],
                        ['nombre' => 'Alga wakame',  'disponible' => false],
                    ],
                ],
            ],
            'Sushi' => [
                [
                    'emoji' => '🍣', 'nombre' => 'Sushi Mixto x12',
                    'descripcion' => 'Selección de nigiri y maki: salmón, atún, pepino y aguacate',
                    'precio' => 58.00, 'tiempo' => '25 min',
                    'insumos' => [
                        ['nombre' => 'Arroz sushi',   'disponible' => true],
                        ['nombre' => 'Salmón fresco', 'disponible' => true],
                        ['nombre' => 'Atún fresco',   'disponible' => true],
                        ['nombre' => 'Aguacate',      'disponible' => true],
                        ['nombre' => 'Nori',          'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🌯', 'nombre' => 'Sashimi Especial',
                    'descripcion' => 'Láminas frescas de salmón, atún y hamachi con jengibre',
                    'precio' => 65.00, 'tiempo' => '15 min',
                    'insumos' => [
                        ['nombre' => 'Salmón fresco',       'disponible' => true],
                        ['nombre' => 'Atún fresco',         'disponible' => true],
                        ['nombre' => 'Hamachi',             'disponible' => false],
                        ['nombre' => 'Jengibre encurtido',  'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🍱', 'nombre' => 'Dragon Roll',
                    'descripcion' => 'Roll de langostino tempura cubierto de aguacate y salsa unagi',
                    'precio' => 48.00, 'tiempo' => '20 min',
                    'insumos' => [
                        ['nombre' => 'Langostinos',  'disponible' => false],
                        ['nombre' => 'Aguacate',     'disponible' => true],
                        ['nombre' => 'Salsa unagi',  'disponible' => true],
                        ['nombre' => 'Arroz sushi',  'disponible' => true],
                    ],
                ],
                [
                    'emoji' => '🥢', 'nombre' => 'California Roll x8',
                    'descripcion' => 'Roll clásico de cangrejo, pepino y aguacate con semillas de sésamo',
                    'precio' => 32.00, 'tiempo' => '15 min',
                    'insumos' => [
                        ['nombre' => 'Cangrejo imitación', 'disponible' => true],
                        ['nombre' => 'Pepino',             'disponible' => true],
                        ['nombre' => 'Aguacate',           'disponible' => true],
                        ['nombre' => 'Arroz sushi',        'disponible' => true],
                    ],
                ],
            ],
        ];

        foreach ($carta as $catNombre => $platos) {
            $catId = DB::table('categorias')->insertGetId([
                'nombre'     => $catNombre,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($platos as $p) {
                // Calcular estado según insumos
                $faltantes = collect($p['insumos'])->where('disponible', false)->count();
                $total     = count($p['insumos']);
                $estado = match(true) {
                    $faltantes === 0      => 'disponible',
                    $faltantes === $total => 'no-disponible',
                    default               => 'insumo-faltante',
                };

                $platoId = DB::table('platos')->insertGetId([
                    'categoria_id'       => $catId,
                    'nombre'             => $p['nombre'],
                    'emoji'              => $p['emoji'],
                    'descripcion'        => $p['descripcion'],
                    'precio'             => $p['precio'],
                    'tiempo_preparacion' => $p['tiempo'],
                    'estado'             => $estado,
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]);

                foreach ($p['insumos'] as $ins) {
                    DB::table('insumos')->insert([
                        'plato_id'   => $platoId,
                        'nombre'     => $ins['nombre'],
                        'disponible' => $ins['disponible'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // ── 4. CLIENTES + RESERVAS DE EJEMPLO ────────────────────────────────
        $clientesData = [
            ['nombre' => 'Carlos Mendoza',  'telefono' => '987654321'],
            ['nombre' => 'Lucía Fernández', 'telefono' => '912345678'],
            ['nombre' => 'Roberto Silva',   'telefono' => '945111222'],
            ['nombre' => 'Ana Torres',      'telefono' => '933777888'],
            ['nombre' => 'Miguel Quispe',   'telefono' => '966222333'],
            ['nombre' => 'Sofía Paredes',   'telefono' => '978444555'],
            ['nombre' => 'Diego Castillo',  'telefono' => '901666777'],
            ['nombre' => 'Valeria Ríos',    'telefono' => '955888111'],
            ['nombre' => 'Jorge Huanca',    'telefono' => '922333444'],
            ['nombre' => 'Paola Vega',      'telefono' => '944555666'],
        ];

        $clienteIds = [];
        foreach ($clientesData as $c) {
            $clienteIds[$c['telefono']] = DB::table('clientes')->insertGetId([
                'nombre'     => $c['nombre'],
                'telefono'   => $c['telefono'],
                'etiqueta'   => 'Nuevo',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Obtener IDs de mesas por nombre
        $mesaIds = DB::table('mesas')->pluck('id', 'nombre');

        $reservasData = [
            ['tel' => '987654321', 'mesa' => 'Mesa 3',  'fecha' => '2025-07-10', 'hora' => '20:00', 'personas' => 4, 'estado' => 'confirmada', 'ocasion' => 'Cumpleaños'],
            ['tel' => '912345678', 'mesa' => 'Mesa 7',  'fecha' => '2025-07-10', 'hora' => '21:00', 'personas' => 2, 'estado' => 'pendiente',  'ocasion' => ''],
            ['tel' => '945111222', 'mesa' => 'Mesa 1',  'fecha' => '2025-07-10', 'hora' => '19:30', 'personas' => 6, 'estado' => 'confirmada', 'ocasion' => 'Reunión empresa'],
            ['tel' => '933777888', 'mesa' => 'Mesa 5',  'fecha' => '2025-07-11', 'hora' => '20:30', 'personas' => 3, 'estado' => 'cancelada',  'ocasion' => ''],
            ['tel' => '966222333', 'mesa' => 'Mesa 9',  'fecha' => '2025-07-11', 'hora' => '21:30', 'personas' => 5, 'estado' => 'pendiente',  'ocasion' => 'Aniversario'],
            ['tel' => '978444555', 'mesa' => 'Mesa 4',  'fecha' => '2025-07-12', 'hora' => '20:00', 'personas' => 2, 'estado' => 'confirmada', 'ocasion' => ''],
            ['tel' => '901666777', 'mesa' => 'Mesa 2',  'fecha' => '2025-07-12', 'hora' => '19:00', 'personas' => 8, 'estado' => 'pendiente',  'ocasion' => 'VIP'],
            ['tel' => '955888111', 'mesa' => 'Mesa 6',  'fecha' => '2025-07-13', 'hora' => '20:30', 'personas' => 2, 'estado' => 'pendiente',  'ocasion' => 'Propuesta'],
            ['tel' => '922333444', 'mesa' => 'Mesa 11', 'fecha' => '2025-07-13', 'hora' => '20:00', 'personas' => 3, 'estado' => 'pendiente',  'ocasion' => ''],
            ['tel' => '944555666', 'mesa' => 'Mesa 13', 'fecha' => '2025-07-14', 'hora' => '21:00', 'personas' => 2, 'estado' => 'confirmada', 'ocasion' => 'Aniversario'],
        ];

        foreach ($reservasData as $r) {
            DB::table('reservas')->insert([
                'cliente_id' => $clienteIds[$r['tel']],
                'mesa_id'    => $mesaIds[$r['mesa']],
                'fecha'      => $r['fecha'],
                'hora'       => $r['hora'],
                'personas'   => $r['personas'],
                'estado'     => $r['estado'],
                'ocasion'    => $r['ocasion'] ?: null,
                'es_nueva'   => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Recalcular etiquetas de clientes según reservas insertadas
        foreach ($clienteIds as $id) {
            $total = DB::table('reservas')->where('cliente_id', $id)->count();
            $etiqueta = match(true) {
                $total >= 5 => 'VIP',
                $total >= 3 => 'Frecuente',
                $total >= 2 => 'Regular',
                default     => 'Nuevo',
            };
            DB::table('clientes')->where('id', $id)->update(['etiqueta' => $etiqueta]);
        }

        $this->command->info('✅ Seeder completado: admin, 15 mesas, 12 platos, 10 clientes y 10 reservas insertados.');
    }
}
