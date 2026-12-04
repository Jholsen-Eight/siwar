<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuarios de acceso (contraseña: password)
        User::updateOrCreate(
            ['email' => 'admin@siwar.test'],
            [
                'name'     => 'Administrador SIWAR',
                'rol'      => 'administrador',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'cajero@siwar.test'],
            [
                'name'     => 'Operador Mostrador',
                'rol'      => 'cajero',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Catálogo de Servicios de SIWAR
        $servicios = [
            ['nombre' => 'Fotocopia B/N A4', 'categoria' => 'Fotocopias', 'precio_unitario' => 0.10, 'unidad_medida' => 'hoja'],
            ['nombre' => 'Impresión láser B/N A4', 'categoria' => 'Impresiones', 'precio_unitario' => 0.20, 'unidad_medida' => 'hoja'],
            ['nombre' => 'Impresión a color A4', 'categoria' => 'Impresiones', 'precio_unitario' => 1.00, 'unidad_medida' => 'hoja'],
            ['nombre' => 'Escaneo de documentos', 'categoria' => 'Escaneos', 'precio_unitario' => 0.50, 'unidad_medida' => 'página'],
            ['nombre' => 'Anillado espiral plástico (hasta 100h)', 'categoria' => 'Anillados', 'precio_unitario' => 4.50, 'unidad_medida' => 'juego'],
            ['nombre' => 'Tipeo y redacción de documentos', 'categoria' => 'Tipeos', 'precio_unitario' => 3.00, 'unidad_medida' => 'página'],
            ['nombre' => 'Ploteo de planos A1 B/N', 'categoria' => 'Ploteos', 'precio_unitario' => 8.00, 'unidad_medida' => 'plano'],
        ];

        foreach ($servicios as $servicio) {
            Servicio::updateOrCreate(['nombre' => $servicio['nombre']], $servicio);
        }

        // 3. Productos de librería y oficina
        $productos = [
            ['codigo' => 'PROD-001', 'nombre' => 'Millar Papel Bond A4 75g', 'marca' => 'Atlas', 'precio_venta' => 26.00, 'stock' => 25],
            ['codigo' => 'PROD-002', 'nombre' => 'Folder Manila A4', 'marca' => 'Standford', 'precio_venta' => 0.80, 'stock' => 150],
            ['codigo' => 'PROD-003', 'nombre' => 'Sobre Manila A4', 'marca' => 'Gallo', 'precio_venta' => 1.00, 'stock' => 100],
            ['codigo' => 'PROD-004', 'nombre' => 'Lapicero tinta seca azul', 'marca' => 'Faber-Castell', 'precio_venta' => 1.50, 'stock' => 60],
        ];

        foreach ($productos as $producto) {
            Producto::updateOrCreate(['codigo' => $producto['codigo']], $producto);
        }

        // 4. Clientes iniciales de prueba
        Cliente::updateOrCreate(
            ['numero_documento' => '00000000'],
            [
                'tipo_documento' => 'DNI',
                'nombre_razon'   => 'Cliente General / Mostrador',
                'telefono'       => null,
                'email'          => null,
            ]
        );

        Cliente::updateOrCreate(
            ['numero_documento' => '20601234567'],
            [
                'tipo_documento' => 'RUC',
                'nombre_razon'   => 'Constructora Andina S.A.C.',
                'telefono'       => '984112233',
                'email'          => 'logistica@constructoraandina.pe',
            ]
        );
    }
}