@extends('template_admin.index')
@section('title', 'Editar Veículo')

@section('content')
<h1>Editar Veículo</h1>

{{-- Filtro --}}
<form action="{{ route('admin.veiculos.edit', $veiculo->id) }}" method="GET" class="mb-4">
    <div class="row">

        <div class="col-md-6">
            <label for="marca_id" class="form-label">Marca</label>
            <select name="marca_id" id="marca_id" class="form-control" required>
                <option value="">Selecione...</option>
                @foreach($marcas as $marca)
                    <option value="{{ $marca->id }}"
                        {{ (request('marca_id', $veiculo->marca_id) == $marca->id) ? 'selected' : '' }}>
                        {{ $marca->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Filtrar Modelos</button>
        </div>

    </div>
</form>

<form action="{{ route('admin.veiculos.update', $veiculo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="marca_id" value="{{ request('marca_id', $veiculo->marca_id) }}">

    <div class="row">

        {{-- Modelo --}}
        <div class="col-md-6 mb-3">
            <label for="modelo_id" class="form-label">Modelo</label>
            <select name="modelo_id" id="modelo_id" class="form-control" required>
                @foreach($modelos as $modelo)
                    <option value="{{ $modelo->id }}"
                        {{ (old('modelo_id', $veiculo->modelo_id) == $modelo->id) ? 'selected' : '' }}>
                        {{ $modelo->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Cor --}}
        <div class="col-md-6 mb-3">
            <label for="cor_id" class="form-label">Cor</label>
            <select name="cor_id" id="cor_id" class="form-control" required>
                @foreach($cores as $cor)
                    <option value="{{ $cor->id }}"
                        {{ (old('cor_id', $veiculo->cor_id) == $cor->id) ? 'selected' : '' }}>
                        {{ $cor->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Ano --}}
        <div class="col-md-6 mb-3">
            <label for="ano" class="form-label">Ano</label>
            <input type="number" class="form-control" id="ano" name="ano"
                   value="{{ old('ano', $veiculo->ano) }}">
        </div>

        {{-- Quilometragem --}}
        <div class="col-md-6 mb-3">
            <label for="quilometragem" class="form-label">Quilometragem</label>
            <input type="number" class="form-control" id="quilometragem" name="quilometragem"
                   value="{{ old('quilometragem', $veiculo->quilometragem) }}">
        </div>

        {{-- Valor --}}
        <div class="col-md-6 mb-3">
            <label for="valor" class="form-label">Valor</label>
            <input type="number" step="0.01" class="form-control" id="valor" name="valor"
                   value="{{ old('valor', $veiculo->valor) }}">
        </div>

        {{-- Descrição --}}
        <div class="col-12 mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3">
                {{ old('descricao', $veiculo->descricao) }}
            </textarea>
        </div>

        {{-- Fotos --}}
        <div class="col-md-4 mb-3">
            <label for="foto_principal" class="form-label">Foto Principal (URL)</label>
            <input type="text" class="form-control" id="foto_principal" name="foto_principal"
                   value="{{ old('foto_principal', $veiculo->foto_principal) }}">
        </div>

        <div class="col-md-4 mb-3">
            <label for="foto_dois" class="form-label">Foto Secundária 1 (URL)</label>
            <input type="text" class="form-control" id="foto_dois" name="foto_dois"
                   value="{{ old('foto_dois', $veiculo->foto_dois) }}">
        </div>

        <div class="col-md-4 mb-3">
            <label for="foto_tres" class="form-label">Foto Secundária 2 (URL)</label>
            <input type="text" class="form-control" id="foto_tres" name="foto_tres"
                   value="{{ old('foto_tres', $veiculo->foto_tres) }}">
        </div>

    </div>

    <button type="submit" class="btn btn-success mt-3">Atualizar</button>
    <a href="{{ route('admin.veiculos.index') }}" class="btn btn-secondary mt-3">Cancelar</a>
</form>

@endsection
