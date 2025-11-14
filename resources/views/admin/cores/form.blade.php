@extends('template_admin.index')

@section('content')
<h2>{{ isset($core) ? 'Editar Cor' : 'Nova Cor' }}</h2>

<form action="{{ isset($core) ? route('admin.cores.update', $core) : route('admin.cores.store') }}" method="POST">
    @csrf
    @if(isset($core))
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="nome" class="form-label">Nome da Cor</label>
        <input type="text" name="nome" id="nome" class="form-control"
               value="{{ old('nome', $core->nome ?? '') }}" required>
    </div>

    <button type="submit" class="btn btn-success">Salvar</button>
    <a href="{{ route('admin.cores.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
