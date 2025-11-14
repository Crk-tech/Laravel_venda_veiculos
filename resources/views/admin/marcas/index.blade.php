@extends('template_admin.index')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Marcas</h2>
    <a href="{{ route('admin.marcas.create') }}" class="btn btn-primary">Nova Marca</a>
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
        @forelse($marcas as $marca)
            <tr>
                <td>{{ $marca->id }}</td>
                <td>{{ $marca->nome }}</td>
                <td>
                    <a href="{{ route('admin.marcas.edit', $marca) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('admin.marcas.destroy', $marca) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Deseja excluir esta marca?')">Excluir</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center">Nenhuma marca cadastrada.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
