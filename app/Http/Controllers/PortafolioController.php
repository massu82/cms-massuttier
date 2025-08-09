<?php

namespace App\Http\Controllers;

use App\Models\{Portafolio, Servicio, Cliente};

class PortafolioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::orderBy('orden')->get();
        $clientes = Cliente::orderBy('nombre')->get();

        $q = Portafolio::query()
            ->when(request('servicio'), fn($qq) => $qq->where('servicio_id', request('servicio')))
            ->when(request('cliente'), fn($qq) => $qq->where('cliente_id', request('cliente')))
            ->when(request('s'), fn($qq) => $qq->where('titulo', 'like', '%' . request('s') . '%'))
            ->latest()->paginate(12)->withQueryString();

        return view('portafolio.index', ['portafolios' => $q, 'servicios' => $servicios, 'clientes' => $clientes]);
    }

    public function show(string $slug)
    {
        $p = Portafolio::where('slug', $slug)->firstOrFail();
        return view('portafolio.show', compact('p'));
    }
}
