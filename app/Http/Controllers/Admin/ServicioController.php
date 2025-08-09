<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servicio;
use App\Http\Requests\StoreServicioRequest;
use App\Http\Requests\UpdateServicioRequest;
use Illuminate\Support\Str;

class ServicioController extends Controller
{
    public function index()
    {
        $servicios = Servicio::orderBy('orden')->paginate(20);
        return view('admin.servicios.index', compact('servicios'));
    }

    public function create()
    {
        return view('admin.servicios.create');
    }

    public function store(StoreServicioRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['nombre']);

        Servicio::create($data);
        return redirect()->route('admin.servicios.index')->with('status', 'Servicio creado');
    }

    public function edit(Servicio $servicio)
    {
        return view('admin.servicios.edit', compact('servicio'));
    }

    public function update(UpdateServicioRequest $request, Servicio $servicio)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['nombre']);

        $servicio->update($data);
        return redirect()->route('admin.servicios.index')->with('status', 'Servicio actualizado');
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return back()->with('status', 'Servicio eliminado');
    }
}
