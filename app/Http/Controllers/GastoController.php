<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGastoRequest;
use App\Models\Gasto;

class GastoController extends Controller
{
    public function index()
    {
        $gastos   = Gasto::with('user')->orderByDesc('fecha')->orderByDesc('id')->paginate(12);
        $totalMes = Gasto::whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->sum('monto');

        return view('gastos.index', compact('gastos', 'totalMes'));
    }

    public function create()
    {
        return view('gastos.create');
    }

    public function store(StoreGastoRequest $request)
    {
        Gasto::create([
            ...$request->validated(),
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('gastos.index')
            ->with('success', 'Gasto registrado correctamente.');
    }

    public function destroy(Gasto $gasto)
    {
        $gasto->delete();

        return redirect()
            ->route('gastos.index')
            ->with('success', 'Gasto eliminado.');
    }
}