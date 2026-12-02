
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Preço</title>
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
            <a class="nav-link active" href="{{ route('precos') }}">Preços</a>
            <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Editar Preço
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
                    <h5 class="mb-0">Alterar Preço</h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hospedagem</label>

                        <input
                                type="text"
                                class="form-control"
                                value="{{ $preco->hospedagem->titulo ?? 'Não informado' }}"
                                disabled>
                    </div>

                    <form action="{{ route('precos.update', $preco->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="data_inicio" class="form-label fw-semibold">
                                Data Inicial
                            </label>

                            <input
                                    type="date"
                                    class="form-control @error('data_inicio') is-invalid @enderror"
                                    id="data_inicio"
                                    name="data_inicio"
                                    value="{{ old('data_inicio', $preco->data_inicio->format('Y-m-d')) }}"
                                    required>

                            @error('data_inicio')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="data_fim" class="form-label fw-semibold">
                                Data Final
                            </label>

                            <input
                                    type="date"
                                    class="form-control @error('data_fim') is-invalid @enderror"
                                    id="data_fim"
                                    name="data_fim"
                                    value="{{ old('data_fim', $preco->data_fim->format('Y-m-d')) }}"
                                    required>

                            @error('data_fim')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="valor_diaria" class="form-label fw-semibold">
                                Valor da Diária (R$)
                            </label>

                            <input
                                    type="number"
                                    step="0.01"
                                    min="0.01"
                                    class="form-control @error('valor_diaria') is-invalid @enderror"
                                    id="valor_diaria"
                                    name="valor_diaria"
                                    value="{{ old('valor_diaria', $preco->valor_diaria) }}"
                                    required>

                            @error('valor_diaria')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">

                            <button type="submit" class="btn btn-success px-4">
                                Atualizar Preço
                            </button>

                            <a href="{{ route('precos') }}" class="btn btn-outline-secondary">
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
