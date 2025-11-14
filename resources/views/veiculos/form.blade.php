{{-- Escolha da marca e modelos relacionados --}}
<div class="mb-3">
    <label for="marca_id" class="form-label">Marca</label>

    <form id="marcaForm" method="GET" action="{{ route('admin.veiculos.create') }}">
        <select class="form-control" id="marca_id" name="marca_id" onchange="this.form.submit()">
            <option value="">Selecione...</option>
            @foreach($marcas as $marca)
                <option value="{{ $marca->id }}" {{ (isset($marcaId) && $marcaId == $marca->id) ? 'selected' : '' }}>
                    {{ $marca->nome }}
                </option>
            @endforeach
        </select>
    </form>
</div>

<div class="mb-3">
    <label for="modelo_id" class="form-label">Modelo</label>
    <select class="form-control" id="modelo_id" name="modelo_id" required>
        <option value="">Selecione...</option>
        @foreach($modelos as $modelo)
            <option value="{{ $modelo->id }}" {{ old('modelo_id', $veiculo->modelo_id ?? '') == $modelo->id ? 'selected' : '' }}>
                {{ $modelo->nome }}
            </option>
        @endforeach
    </select>
</div>

{{-- Cor --}}
<div class="mb-3">
    <label for="cor_id" class="form-label">Cor</label>
    <select class="form-control" id="cor_id" name="cor_id" required>
        <option value="">Selecione...</option>
        @foreach($cores as $cor)
            <option value="{{ $cor->id }}" {{ old('cor_id', $veiculo->cor_id ?? '') == $cor->id ? 'selected' : '' }}>
                {{ $cor->nome }}
            </option>
        @endforeach
    </select>
</div>

{{-- Campos de dados do veículo --}}
<div class="mb-3">
    <label for="ano" class="form-label">Ano</label>
    <input type="number" class="form-control" id="ano" name="ano" value="{{ old('ano', $veiculo->ano ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="quilometragem" class="form-label">Quilometragem</label>
    <input type="number" class="form-control" id="quilometragem" name="quilometragem" value="{{ old('quilometragem', $veiculo->quilometragem ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="valor" class="form-label">Valor</label>
    <input type="number" step="0.01" class="form-control" id="valor" name="valor" value="{{ old('valor', $veiculo->valor ?? '') }}" required>
</div>

<div class="mb-3">
    <label for="foto_principal" class="form-label">Foto Principal (URL)</label>
    <input type="text" class="form-control" id="foto_principal" name="foto_principal" value="{{ old('foto_principal', $veiculo->foto_principal ?? '') }}">
</div>

<div class="mb-3">
    <label for="foto_dois" class="form-label">Foto Secundária 1 (URL)</label>
    <input type="text" class="form-control" id="foto_dois" name="foto_dois" value="{{ old('foto_dois', $veiculo->foto_dois ?? '') }}">
</div>

<div class="mb-3">
    <label for="foto_tres" class="form-label">Foto Secundária 2 (URL)</label>
    <input type="text" class="form-control" id="foto_tres" name="foto_tres" value="{{ old('foto_tres', $veiculo->foto_tres ?? '') }}">
</div>
