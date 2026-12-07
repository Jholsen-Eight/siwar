<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente', 'user'])
            ->orderByDesc('id')
            ->paginate(12);

        $totalHoy = Venta::whereDate('created_at', today())->sum('total');

        return view('ventas.index', compact('ventas', 'totalHoy'));
    }

    public function create()
    {
        $clientes  = Cliente::orderBy('nombre_razon')->get();
        $productos = Producto::where('stock', '>', 0)->orderBy('nombre')->get();

        return view('ventas.create', compact('clientes', 'productos'));
    }

    public function store(StoreVentaRequest $request)
    {
        $datos = $request->validated();

        if (!empty($datos['producto_id'])) {
            $producto = Producto::findOrFail($datos['producto_id']);
            if ($producto->stock < $datos['cantidad']) {
                return back()
                    ->withErrors(['cantidad' => "Stock insuficiente. Solo quedan {$producto->stock} unidades de {$producto->nombre}."])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($datos) {
            Venta::create([
                'cliente_id'  => $datos['cliente_id'] ?? null,
                'user_id'     => auth()->id(),
                'concepto'    => $datos['concepto'],
                'total'       => $datos['total'],
                'metodo_pago' => $datos['metodo_pago'],
            ]);

            if (!empty($datos['producto_id'])) {
                Producto::where('id', $datos['producto_id'])->decrement('stock', $datos['cantidad']);
            }
        });

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Venta registrada en caja correctamente.');
    }

    public function destroy(Venta $venta)
    {
        $venta->delete();

        return redirect()
            ->route('ventas.index')
            ->with('success', 'Registro de venta anulado.');
    }
}