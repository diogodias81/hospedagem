<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Hospedagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link" href="{{ route('enderecos') }}">Endereços</a>
            <a class="nav-link" href="{{ route('comodidades') }}">Comodidades</a>
            <a class="nav-link" href="{{ route('precos') }}">Preços</a>
            <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
            <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Editar Hospedagem
            </h2>

            @if(session('sucesso'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('sucesso') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Alterar Hospedagem</h5>
                </div>

                <div class="card-body p-4">

                    <form action="{{ route('hospedagens.update', $hospedagem->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="titulo" class="form-label fw-semibold">Título</label>

                            <input
                                    type="text"
                                    class="form-control @error('titulo') is-invalid @enderror"
                                    id="titulo"
                                    name="titulo"
                                    value="{{ old('titulo', $hospedagem->titulo) }}"
                                    required>

                            @error('titulo')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="descricao" class="form-label fw-semibold">Descrição</label>

                            <textarea
                                    class="form-control @error('descricao') is-invalid @enderror"
                                    id="descricao"
                                    name="descricao"
                                    rows="4"
                                    required>{{ old('descricao', $hospedagem->descricao) }}</textarea>

                            @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tipo_propriedade" class="form-label fw-semibold">
                                Tipo de propriedade
                            </label>

                            <select
                                    class="form-select @error('tipo_propriedade') is-invalid @enderror"
                                    id="tipo_propriedade"
                                    name="tipo_propriedade"
                                    required>

                                <option value="">Selecione o tipo</option>

                                <option value="Casa" @selected(old('tipo_propriedade', $hospedagem->tipo_propriedade) == 'Casa')>Casa</option>
                                <option value="Apartamento" @selected(old('tipo_propriedade', $hospedagem->tipo_propriedade) == 'Apartamento')>Apartamento</option>
                                <option value="Quarto" @selected(old('tipo_propriedade', $hospedagem->tipo_propriedade) == 'Quarto')>Quarto</option>
                                <option value="Chalé" @selected(old('tipo_propriedade', $hospedagem->tipo_propriedade) == 'Chalé')>Chalé</option>
                                <option value="Pousada" @selected(old('tipo_propriedade', $hospedagem->tipo_propriedade) == 'Pousada')>Pousada</option>

                            </select>

                            @error('tipo_propriedade')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="capacidade_hospedes" class="form-label fw-semibold">
                                    Capacidade de hóspedes
                                </label>

                                <input
                                        type="number"
                                        class="form-control @error('capacidade_hospedes') is-invalid @enderror"
                                        id="capacidade_hospedes"
                                        name="capacidade_hospedes"
                                        value="{{ old('capacidade_hospedes', $hospedagem->capacidade_hospedes) }}"
                                        min="1"
                                        required>

                                @error('capacidade_hospedes')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="quantidade_quartos" class="form-label fw-semibold">
                                    Quantidade de quartos
                                </label>

                                <input
                                        type="number"
                                        class="form-control @error('quantidade_quartos') is-invalid @enderror"
                                        id="quantidade_quartos"
                                        name="quantidade_quartos"
                                        value="{{ old('quantidade_quartos', $hospedagem->quantidade_quartos) }}"
                                        min="0"
                                        required>

                                @error('quantidade_quartos')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="quantidade_camas" class="form-label fw-semibold">
                                    Quantidade de camas
                                </label>

                                <input
                                        type="number"
                                        class="form-control @error('quantidade_camas') is-invalid @enderror"
                                        id="quantidade_camas"
                                        name="quantidade_camas"
                                        value="{{ old('quantidade_camas', $hospedagem->quantidade_camas) }}"
                                        min="0"
                                        required>

                                @error('quantidade_camas')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="quantidade_banheiros" class="form-label fw-semibold">
                                    Quantidade de banheiros
                                </label>

                                <input
                                        type="number"
                                        class="form-control @error('quantidade_banheiros') is-invalid @enderror"
                                        id="quantidade_banheiros"
                                        name="quantidade_banheiros"
                                        value="{{ old('quantidade_banheiros', $hospedagem->quantidade_banheiros) }}"
                                        min="0"
                                        required>

                                @error('quantidade_banheiros')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mb-3">
                            <label for="ativo" class="form-label fw-semibold">Situação</label>

                            <select class="form-select" id="ativo" name="ativo">
                                <option value="1" @selected(old('ativo', $hospedagem->ativo) == 1)>Ativa</option>
                                <option value="0" @selected(old('ativo', $hospedagem->ativo) == 0)>Inativa</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">

                            <button type="submit" class="btn btn-success px-4">
                                Atualizar Hospedagem
                            </button>

                            <a href="{{ route('hospedagens') }}" class="btn btn-outline-secondary">
                                Cancelar Edição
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
