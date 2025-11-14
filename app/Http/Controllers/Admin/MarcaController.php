<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::all();
        return view('admin.marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('admin.marcas.form');
    }

    public function store(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        Marca::create($request->only('nome'));

        return redirect()->route('admin.marcas.index')->with('success', 'Marca cadastrada com sucesso!');
    }

    public function edit(Marca $marca)
    {
        return view('admin.marcas.form', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        $marca->update($request->only('nome'));

        return redirect()->route('admin.marcas.index')->with('success', 'Marca atualizada com sucesso!');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();
        return redirect()->route('admin.marcas.index')->with('success', 'Marca excluída com sucesso!');
    }
}
