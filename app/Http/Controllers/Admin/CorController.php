<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cor;
use Illuminate\Http\Request;

class CorController extends Controller
{
    public function index()
    {
        $cores = Cor::all();
        return view('admin.cores.index', compact('cores'));
    }

    public function create()
    {
        return view('admin.cores.form');
    }

    public function store(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        Cor::create($request->only('nome'));

        return redirect()->route('admin.cores.index')->with('success', 'Cor cadastrada com sucesso!');
    }

    public function edit(Cor $core)
    {
        return view('admin.cores.form', compact('core'));
    }

    public function update(Request $request, Cor $core)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        $core->update($request->only('nome'));

        return redirect()->route('admin.cores.index')->with('success', 'Cor atualizada com sucesso!');
    }

    public function destroy(Cor $core)
    {
        $core->delete();
        return redirect()->route('admin.cores.index')->with('success', 'Cor excluída com sucesso!');
    }
}
