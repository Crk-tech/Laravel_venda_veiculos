@extends('template_admin.index')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Cores</h2>
    <a href="{{ route('admin.cores.create') }}" class="btn btn-primary">Nova Cor</a>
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
        @forelse($cores as $core)
            <tr>
                <td>{{ $core->id }}</td>
                <td>{{ $core->nome }}</td>
                <td>
                    <a href="{{ route('admin.cores.edit', $core) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('admin.cores.destroy', $core) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Tem certeza que deseja excluir esta cor?')">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="text-center">Nenhuma cor cadastrada.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
