<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use App\Models\{Portafolio, Servicio, Cliente};

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            url('/'),
            route('portafolio.index'),
            route('servicios.index'),
            route('clientes.index'),
        ];

        $portafolios = Portafolio::select('slug', 'updated_at')->get();
        $servicios = Servicio::select('slug', 'updated_at')->get();
        $clientes = Cliente::select('slug', 'updated_at')->get();

        $content = view('sitemap', compact('urls', 'portafolios', 'servicios', 'clientes'))->render();

        return new Response($content, 200, ['Content-Type' => 'application/xml']);
    }
}
