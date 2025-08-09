<?php

namespace App\Http\Controllers;

use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::orderBy('nombre')->paginate(24);
        return view('clientes.index', compact('clientes'));
    }

    public function show(string $slug)
    {
        $cliente = Cliente::where('slug', $slug)->firstOrFail();
        $portafolios = $cliente->portafolios()->latest()->paginate(12);
        return view('clientes.show', compact('cliente', 'portafolios'));
    }
}
