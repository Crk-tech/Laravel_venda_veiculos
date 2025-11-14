<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Modelo;
use Illuminate\Http\Request;

class ModeloController extends Controller
{
    public function index()
    {
        $modelos = Modelo::all();
        return view('admin.modelos.index', compact('modelos'));
    }

    public function create()
    {
        $marcas = \App\Models\Marca::all();
        return view('admin.modelos.form', compact('marcas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'marca_id' => 'required|exists:marcas,id'
        ]);

        Modelo::create($request->only(['nome', 'marca_id']));

        return redirect()->route('admin.modelos.index')->with('success', 'Modelo cadastrado com sucesso!');
    }

    public function edit(Modelo $modelo)
    {
        $marcas = \App\Models\Marca::all();
        return view('admin.modelos.form', compact('modelo', 'marcas'));
    }

    public function update(Request $request, Modelo $modelo)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        $modelo->update($request->only('nome'));

        return redirect()->route('admin.modelos.index')->with('success', 'Modelo atualizado com sucesso!');
    }

    public function destroy(Modelo $modelo)
    {
        $modelo->delete();
        return redirect()->route('admin.modelos.index')->with('success', 'Modelo excluído com sucesso!');
    }
}
