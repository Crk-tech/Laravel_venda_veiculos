@extends('template_admin.index')

@section('content')
<h2>{{ isset($modelo) ? 'Editar Modelo' : 'Novo Modelo' }}</h2>

<form action="{{ isset($modelo) ? route('admin.modelos.update', $modelo) : route('admin.modelos.store') }}" method="POST" class="mt-3">
    @csrf
    @if(isset($modelo))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="marca_id" class="form-label">Marca</label>
        <select name="marca_id" id="marca_id" class="form-select" required>
            <option value="">Selecione uma marca</option>
            @foreach($marcas as $marca)
                <option value="{{ $marca->id }}" {{ old('marca_id', $modelo->marca_id ?? '') == $marca->id ? 'selected' : '' }}>
                    {{ $marca->nome }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="nome" class="form-label">Nome do Modelo</label>
        <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome', $modelo->nome ?? '') }}" required>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('admin.modelos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
