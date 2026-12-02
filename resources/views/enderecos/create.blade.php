<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar Endereço</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link active" href="{{ route('enderecos') }}">Endereços</a>
            <a class="nav-link" href="{{ route('comodidades') }}">Comodidades</a>
            <a class="nav-link" href="{{ route('precos') }}">Preços</a>
            <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Cadastrar Endereço
            </h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Novo Endereço</h5>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('enderecos.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="hospedagem_id" class="form-label fw-semibold">
                                Hospedagem
                            </label>

                            <select
                                    class="form-select @error('hospedagem_id') is-invalid @enderror"
                                    id="hospedagem_id"
                                    name="hospedagem_id"
                                    required>

                                <option value="">Selecione uma hospedagem</option>

                                @foreach($hospedagens as $hospedagem)
                                    <option value="{{ $hospedagem->id }}"
                                            @selected(old('hospedagem_id') == $hospedagem->id)>
                                        {{ $hospedagem->titulo }}
                                    </option>
                                @endforeach

                            </select>

                            @error('hospedagem_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="rua" class="form-label fw-semibold">Rua</label>

                            <input
                                    type="text"
                                    class="form-control @error('rua') is-invalid @enderror"
                                    id="rua"
                                    name="rua"
                                    value="{{ old('rua') }}"
                                    placeholder="Digite o nome da rua"
                                    required>

                            @error('rua')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="numero" class="form-label fw-semibold">Número</label>

                                <input
                                        type="text"
                                        class="form-control @error('numero') is-invalid @enderror"
                                        id="numero"
                                        name="numero"
                                        value="{{ old('numero') }}"
                                        placeholder="Ex: 123"
                                        required>

                                @error('numero')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-8 mb-3">
                                <label for="bairro" class="form-label fw-semibold">Bairro</label>

                                <input
                                        type="text"
                                        class="form-control @error('bairro') is-invalid @enderror"
                                        id="bairro"
                                        name="bairro"
                                        value="{{ old('bairro') }}"
                                        placeholder="Digite o bairro"
                                        required>

                                @error('bairro')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cidade" class="form-label fw-semibold">Cidade</label>

                                <input
                                        type="text"
                                        class="form-control @error('cidade') is-invalid @enderror"
                                        id="cidade"
                                        name="cidade"
                                        value="{{ old('cidade') }}"
                                        placeholder="Digite a cidade"
                                        required>

                                @error('cidade')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="estado" class="form-label fw-semibold">Estado</label>

                                <input
                                        type="text"
                                        class="form-control @error('estado') is-invalid @enderror"
                                        id="estado"
                                        name="estado"
                                        value="{{ old('estado') }}"
                                        placeholder="Digite o estado"
                                        required>

                                @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pais" class="form-label fw-semibold">País</label>

                                <input
                                        type="text"
                                        class="form-control @error('pais') is-invalid @enderror"
                                        id="pais"
                                        name="pais"
                                        value="{{ old('pais') }}"
                                        placeholder="Digite o país"
                                        required>

                                @error('pais')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="cep" class="form-label fw-semibold">CEP</label>

                                <input
                                        type="text"
                                        class="form-control @error('cep') is-invalid @enderror"
                                        id="cep"
                                        name="cep"
                                        value="{{ old('cep') }}"
                                        placeholder="00000-000"
                                        required>

                                @error('cep')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <button type="submit" class="btn btn-success px-4">
                                Salvar Endereço
                            </button>

                            <a href="{{ route('enderecos') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
