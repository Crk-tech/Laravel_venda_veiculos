@extends('template_admin.index')

@section('content')
<h2>{{ isset($marca) ? 'Editar Marca' : 'Nova Marca' }}</h2>

<form action="{{ isset($marca) ? route('admin.marcas.update', $marca) : route('admin.marcas.store') }}" method="POST" class="mt-3">
    @csrf
    @if(isset($marca))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nome" class="form-label">Nome da Marca</label>
        <input type="text" name="nome" id="nome" class="form-control" value="{{ old('nome', $marca->nome ?? '') }}" required>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('admin.marcas.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
