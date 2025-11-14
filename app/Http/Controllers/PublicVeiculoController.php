<?php

namespace App\Http\Controllers;

use App\Models\Veiculo;

class PublicVeiculoController extends Controller
{
    public function detalhes($id)
    {
        $veiculo = Veiculo::with(['marca','modelo','cor'])->findOrFail($id);

        return view('veiculos.public_detalhes', compact('veiculo'));
    }
}
