@extends('template_admin.index') 
@section('title', 'Lista de Veículos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Veículos</h1>
    <a href="{{ route('admin.veiculos.create') }}" class="btn btn-primary">Novo</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Cor</th>
            <th>Ano</th>
            <th>Valor</th>
            <th>Descrição</th>
            <th>Imagens</th>
            <th class="text-center">Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse($veiculos as $v)
        <tr>
            <td>{{ $v->id }}</td>
            <td>{{ $v->marca->nome ?? '-' }}</td>
            <td>{{ $v->modelo->nome ?? '-' }}</td>
            <td>{{ $v->cor->nome ?? '-' }}</td>
            <td>{{ $v->ano }}</td>
            <td>R$ {{ number_format($v->valor, 2, ',', '.') }}</td>
            <td style="max-width: 250px; white-space: normal; word-wrap: break-word;">
                {{ $v->descricao }}
            </td>
            <td>
                @if($v->foto_principal)
                    <img src="{{ $v->foto_principal }}" width="60" class="rounded mb-1">
                @endif
                @if($v->foto_dois)
                    <img src="{{ $v->foto_dois }}" width="60" class="rounded mb-1">
                @endif
                @if($v->foto_tres)
                    <img src="{{ $v->foto_tres }}" width="60" class="rounded">
                @endif
            </td>
            <td class="text-center">
                <a href="{{ route('admin.veiculos.edit', $v->id) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('admin.veiculos.destroy', $v->id) }}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Tem certeza que deseja excluir este veículo?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center text-muted">Nenhum veículo cadastrado.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
