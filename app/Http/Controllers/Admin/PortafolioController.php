<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Portafolio, Cliente, Servicio};
use App\Http\Requests\{StorePortafolioRequest, UpdatePortafolioRequest};
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortafolioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::orderBy('orden')->get();
        $clientes = Cliente::orderBy('nombre')->get();

        $q = Portafolio::with(['cliente', 'servicio'])
            ->when(request('s'), fn($qq) => $qq->where('titulo', 'like', '%' . request('s') . '%'))
            ->when(request('servicio'), fn($qq) => $qq->where('servicio_id', request('servicio')))
            ->when(request('cliente'), fn($qq) => $qq->where('cliente_id', request('cliente')))
            ->latest();

        $portafolios = $q->paginate(20)->withQueryString();

        return view('admin.portafolios.index', compact('portafolios', 'servicios', 'clientes'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre')->get();
        $servicios = Servicio::orderBy('orden')->get();
        return view('admin.portafolios.create', compact('clientes', 'servicios'));
    }

    public function store(StorePortafolioRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['titulo']);
        $data['destacado'] = $request->boolean('destacado');

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('public/covers');
            $data['cover_path'] = str_replace('public/', '', $path);
        }

        Portafolio::create($data);
        return redirect()->route('admin.portafolios.index')->with('status', 'Proyecto creado');
    }

    public function edit(Portafolio $portafolio)
    {
        $clientes = Cliente::orderBy('nombre')->get();
        $servicios = Servicio::orderBy('orden')->get();
        return view('admin.portafolios.edit', compact('portafolio', 'clientes', 'servicios'));
    }

    public function update(UpdatePortafolioRequest $request, Portafolio $portafolio)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['titulo']);
        $data['destacado'] = $request->boolean('destacado');

        if ($request->hasFile('cover')) {
            if ($portafolio->cover_path) Storage::delete('public/' . $portafolio->cover_path);
            $path = $request->file('cover')->store('public/covers');
            $data['cover_path'] = str_replace('public/', '', $path);
        }

        $portafolio->update($data);
        return redirect()->route('admin.portafolios.index')->with('status', 'Proyecto actualizado');
    }

    public function destroy(Portafolio $portafolio)
    {
        if ($portafolio->cover_path) Storage::delete('public/' . $portafolio->cover_path);
        $portafolio->delete();
        return back()->with('status', 'Proyecto eliminado');
    }
}
