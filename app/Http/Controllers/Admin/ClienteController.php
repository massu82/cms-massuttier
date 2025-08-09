<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClienteController extends Controller
{
    public function index()
    {
        $q = Cliente::query()
            ->when(request('s'), fn($qq) => $qq->where('nombre', 'like', '%' . request('s') . '%'))
            ->orderBy('nombre');

        $clientes = $q->paginate(20)->withQueryString();
        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
    }

    public function store(StoreClienteRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['nombre']);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('public/logos');
            $data['logo_path'] = str_replace('public/', '', $path);
        }

        Cliente::create($data);
        return redirect()->route('admin.clientes.index')->with('status', 'Cliente creado');
    }

    public function edit(Cliente $cliente)
    {
        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['nombre']);

        if ($request->hasFile('logo')) {
            if ($cliente->logo_path) Storage::delete('public/' . $cliente->logo_path);
            $path = $request->file('logo')->store('public/logos');
            $data['logo_path'] = str_replace('public/', '', $path);
        }

        $cliente->update($data);
        return redirect()->route('admin.clientes.index')->with('status', 'Cliente actualizado');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->logo_path) Storage::delete('public/' . $cliente->logo_path);
        $cliente->delete();
        return back()->with('status', 'Cliente eliminado');
    }
}
