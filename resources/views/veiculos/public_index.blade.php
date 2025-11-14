@extends('template_public.index')
@section('title', 'Catálogo de Veículos')

@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-uppercase" style="color: #33393e;">Nossos Veículos</h2>
        <hr class="mx-auto" style="width: 80px; border: 2px solid #5fa9e8;">
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card p-3 shadow-sm">
                <h5>Filtrar</h5>
                <form method="GET" action="{{ route('home') }}">
                    <div class="mb-3">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" name="marca" id="marca" class="form-control" value="{{ request('marca') }}">
                    </div>
                    <div class="mb-3">
                        <label for="modelo" class="form-label">Modelo</label>
                        <input type="text" name="modelo" id="modelo" class="form-control" value="{{ request('modelo') }}">
                    </div>
                    <div class="mb-3">
                        <label for="cor" class="form-label">Cor</label>
                        <input type="text" name="cor" id="cor" class="form-control" value="{{ request('cor') }}">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Aplicar Filtro</button>
                </form>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row">
                @forelse($veiculos as $v)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <img src="{{ $v->foto_principal }}" class="card-img-top" alt="{{ $v->modelo->nome }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $v->marca->nome }} - {{ $v->modelo->nome }}</h5>
                                <p class="card-text mb-2">
                                    Ano: {{ $v->ano }}<br>
                                    Cor: {{ $v->cor->nome }}<br>
                                    Quilometragem: {{ number_format($v->quilometragem, 0, ',', '.') }} km
                                </p>
                                <p class="fw-bold text-primary fs-5 mb-3">R$ {{ number_format($v->valor, 2, ',', '.') }}</p>
                                <a href="{{ route('veiculo.detalhes', $v->id) }}" class="btn btn-outline-primary w-100">Ver detalhes</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Nenhum veículo encontrado.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
