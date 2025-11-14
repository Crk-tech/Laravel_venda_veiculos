<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\VeiculoController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\ModeloController;
use App\Http\Controllers\Admin\CorController;
use App\Models\Veiculo;

Route::get('/', function (\Illuminate\Http\Request $request) {
    $query = Veiculo::with(['marca', 'modelo', 'cor']);

    if ($request->filled('marca')) {
        $query->whereHas('marca', fn($q) => $q->where('nome', 'like', '%' . $request->marca . '%'));
    }
    if ($request->filled('modelo')) {
        $query->whereHas('modelo', fn($q) => $q->where('nome', 'like', '%' . $request->modelo . '%'));
    }
    if ($request->filled('cor')) {
        $query->whereHas('cor', fn($q) => $q->where('nome', 'like', '%' . $request->cor . '%'));
    }

    $veiculos = $query->get();
    return view('veiculos.public_index', compact('veiculos'));
})->name('home');

Route::get('/veiculo/{id}', [\App\Http\Controllers\PublicVeiculoController::class, 'detalhes'])
    ->name('veiculo.detalhes');



Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.veiculos.index');
    })->name('admin.dashboard');

    Route::resource('veiculos', VeiculoController::class)->names('admin.veiculos');
    Route::resource('marcas', MarcaController::class)->names('admin.marcas');
    Route::resource('modelos', ModeloController::class)->names('admin.modelos');
    Route::resource('cores', CorController::class)->names('admin.cores');
});

require __DIR__.'/auth.php';
