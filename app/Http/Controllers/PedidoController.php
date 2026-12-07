<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePedidoRequest;
use App\Http\Requests\UpdatePedidoRequest;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Servicio;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->input('estado');

        $pedidos = Pedido::with(['cliente', 'servicio', 'user'])
            ->when($estado, fn($q) => $q->where('estado', $estado))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pedidos.index', compact('pedidos', 'estado'));
    }

    public function create()
    {
        $clientes  = Cliente::orderBy('nombre_razon')->get();
        $servicios = Servicio::orderBy('categoria')->orderBy('nombre')->get();

        return view('pedidos.create', compact('clientes', 'servicios'));
    }

    public function store(StorePedidoRequest $request)
    {
        $datos    = $request->validated();
        $servicio = Servicio::findOrFail($datos['servicio_id']);

        $total    = round($servicio->precio_unitario * $datos['cantidad'], 2);
        $adelanto = min((float) ($datos['adelanto'] ?? 0), $total);
        $saldo    = round($total - $adelanto, 2);

        Pedido::create([
            'cliente_id'     => $datos['cliente_id'],
            'servicio_id'    => $servicio->id,
            'user_id'        => auth()->id(),
            'cantidad'       => $datos['cantidad'],
            'total'          => $total,
            'adelanto'       => $adelanto,
            'saldo'          => $saldo,
            'estado'         => 'pendiente',
            'fecha_entrega'  => $datos['fecha_entrega'] ?? null,
            'especificacion' => $datos['especificacion'] ?? null,
        ]);

        return redirect()
            ->route('pedidos.index')
            ->with('success', "Pedido registrado (Total: S/ {$total} · Saldo: S/ {$saldo}).");
    }

    public function edit(Pedido $pedido)
    {
        $pedido->load(['cliente', 'servicio']);
        return view('pedidos.edit', compact('pedido'));
    }

    public function update(UpdatePedidoRequest $request, Pedido $pedido)
    {
        $datos    = $request->validated();
        $adelanto = min((float) $datos['adelanto'], (float) $pedido->total);

        if ($datos['estado'] === 'entregado') {
            $adelanto = (float) $pedido->total;
        }

        $saldo = round((float) $pedido->total - $adelanto, 2);

        $pedido->update([
            'estado'   => $datos['estado'],
            'adelanto' => $adelanto,
            'saldo'    => $saldo,
        ]);

        return redirect()
            ->route('pedidos.index')
            ->with('success', 'Estado y pago del pedido actualizados.');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();

        return redirect()
            ->route('pedidos.index')
            ->with('success', 'Pedido eliminado.');
    }
}