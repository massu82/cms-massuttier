<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use App\Models\Portafolio;
use App\Models\Cliente;

class HomeController extends Controller
{
    public function index()
    {
        // Últimos servicios
        $servicios = Servicio::orderBy('orden', 'asc')
            ->take(6)
            ->get();

        // Últimos proyectos del portafolio
        $portafolios = Portafolio::with(['cliente', 'servicio'])
            ->latest()
            ->take(6)
            ->get();

        // Clientes (puedes ordenar como prefieras)
        $clientes = Cliente::orderBy('nombre', 'asc')
            ->take(12)
            ->get();

        return view('home', compact('servicios', 'portafolios', 'clientes'));
    }
}
