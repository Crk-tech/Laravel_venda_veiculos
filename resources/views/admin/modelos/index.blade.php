@extends('template_admin.index')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Modelos</h2>
    <a href="{{ route('admin.modelos.create') }}" class="btn btn-primary">Novo Modelo</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @forelse($modelos as $modelo)
            <tr>
                <td>{{ $modelo->id }}</td>
                <td>{{ $modelo->nome }}</td>
                <td>
                    <a href="{{ route('admin.modelos.edit', $modelo) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('admin.modelos.destroy', $modelo) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir este modelo?')">Excluir</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center">Nenhum modelo cadastrado.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
