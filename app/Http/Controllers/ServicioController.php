<?php

namespace App\Http\Controllers;

use App\Models\Servicio;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::orderBy('orden')->get();
        return view('servicios.index', compact('servicios'));
    }

    public function show(string $slug)
    {
        $servicio = Servicio::where('slug', $slug)->firstOrFail();
        $portafolios = $servicio->portafolios()->latest()->paginate(12);
        return view('servicios.show', compact('servicio', 'portafolios'));
    }
}
