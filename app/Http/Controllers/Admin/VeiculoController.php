<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Veiculo;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\Cor;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
    public function index()
    {
        $veiculos = Veiculo::with(['marca', 'modelo', 'cor'])->get();
        return view('veiculos.index', compact('veiculos'));
    }

    public function create(Request $request)
    {
        $marcas = \App\Models\Marca::all();
        $cores = \App\Models\Cor::all();

        $marcaId = $request->input('marca_id');
        $modelos = [];

        if ($marcaId) {
            $modelos = \App\Models\Modelo::where('marca_id', $marcaId)->get();
        }

        return view('veiculos.cadastrar', compact('marcas', 'cores', 'modelos', 'marcaId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'modelo_id' => 'required|exists:modelos,id',
            'cor_id' => 'required|exists:cores,id',
            'ano' => 'required|integer',
            'quilometragem' => 'required|integer',
            'valor' => 'required|numeric',
            'descricao' => 'nullable|string',
            'foto_principal' => 'nullable|url',
            'foto_dois' => 'nullable|url',
            'foto_tres' => 'nullable|url',
        ]);

        Veiculo::create($request->all());

        return redirect()->route('admin.veiculos.index')->with('success', 'Veículo cadastrado com sucesso!');
    }

    public function edit(Request $request, $id)
    {
        $veiculo = Veiculo::findOrFail($id);
        $marcas = Marca::all();
        $cores = Cor::all();

        $marcaId = $request->get('marca_id', $veiculo->marca_id);
        $modelos = Modelo::where('marca_id', $marcaId)->get();

        return view('.veiculos.alterar', compact('veiculo', 'marcas', 'cores', 'modelos', 'marcaId'));
    }

    public function update(Request $request, Veiculo $veiculo)
    {
        $request->validate([
            'marca_id' => 'required|exists:marcas,id',
            'modelo_id' => 'required|exists:modelos,id',
            'cor_id' => 'required|exists:cores,id',
            'ano' => 'required|integer',
            'quilometragem' => 'required|integer',
            'valor' => 'required|numeric',
            'descricao' => 'nullable|string',
            'foto_principal' => 'nullable|url',
            'foto_dois' => 'nullable|url',
            'foto_tres' => 'nullable|url',
        ]);

        $veiculo->update($request->all());

        return redirect()->route('admin.veiculos.index')->with('success', 'Veículo atualizado com sucesso!');
    }

    public function destroy(Veiculo $veiculo)
    {
        $veiculo->delete();
        return redirect()->route('admin.veiculos.index')->with('success', 'Veículo excluído com sucesso!');
    }
}
