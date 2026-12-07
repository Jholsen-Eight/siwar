<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $servicios = Servicio::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where('nombre', 'ilike', "%{$buscar}%")
                      ->orWhere('categoria', 'ilike', "%{$buscar}%");
            })
            ->orderBy('categoria')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('servicios.index', compact('servicios', 'buscar'));
    }

    public function create()
    {
        return view('servicios.create');
    }

    public function store(StoreServicioRequest $request)
    {
        Servicio::create($request->validated());

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio agregado al tarifario.');
    }

    public function edit(Servicio $servicio)
    {
        return view('servicios.edit', compact('servicio'));
    }

    public function update(UpdateServicioRequest $request, Servicio $servicio)
    {
        $servicio->update($request->validated());

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Tarifa del servicio actualizada.');
    }

    public function destroy(Servicio $servicio)
    {
        if ($servicio->pedidos()->exists()) {
            return redirect()
                ->route('servicios.index')
                ->with('error', 'No se puede eliminar este servicio porque tiene pedidos registrados.');
        }

        $servicio->delete();

        return redirect()
            ->route('servicios.index')
            ->with('success', 'Servicio eliminado del tarifario.');
    }
}