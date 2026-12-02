<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes da Hospedagem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link active" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link" href="{{ route('enderecos') }}">Endereços</a>
            <a class="nav-link" href="{{ route('comodidades') }}">Comodidades</a>
            <a class="nav-link" href="{{ route('precos') }}">Preços</a>
            <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
            <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-10">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Detalhes da Hospedagem
            </h2>

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">{{ $hospedagem->titulo }}</h5>
                </div>

                <div class="card-body p-4">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>ID:</strong>
                            <p>{{ $hospedagem->id }}</p>
                        </div>

                        <div class="col-md-6">
                            <strong>Anfitrião:</strong>
                            <p>{{ $hospedagem->usuario->nome ?? 'Não informado' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Descrição:</strong>
                        <p>{{ $hospedagem->descricao }}</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Tipo de propriedade:</strong>
                            <p>{{ $hospedagem->tipo_propriedade }}</p>
                        </div>

                        <div class="col-md-6">
                            <strong>Capacidade de hóspedes:</strong>
                            <p>{{ $hospedagem->capacidade_hospedes }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <strong>Quartos:</strong>
                            <p>{{ $hospedagem->quantidade_quartos }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Camas:</strong>
                            <p>{{ $hospedagem->quantidade_camas }}</p>
                        </div>

                        <div class="col-md-4">
                            <strong>Banheiros:</strong>
                            <p>{{ $hospedagem->quantidade_banheiros }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Status:</strong>

                        @if($hospedagem->ativo)
                            <span class="badge bg-success">Ativa</span>
                        @else
                            <span class="badge bg-danger">Inativa</span>
                        @endif
                    </div>

                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="mb-0">Endereço</h5>
                </div>

                <div class="card-body p-4">

                    @if($hospedagem->endereco)

                        <p><strong>Rua:</strong> {{ $hospedagem->endereco->rua }}</p>
                        <p><strong>Número:</strong> {{ $hospedagem->endereco->numero }}</p>
                        <p><strong>Bairro:</strong> {{ $hospedagem->endereco->bairro }}</p>
                        <p><strong>Cidade:</strong> {{ $hospedagem->endereco->cidade }}</p>
                        <p><strong>Estado:</strong> {{ $hospedagem->endereco->estado }}</p>
                        <p><strong>País:</strong> {{ $hospedagem->endereco->pais }}</p>
                        <p><strong>CEP:</strong> {{ $hospedagem->endereco->cep }}</p>

                    @else

                        <p class="text-muted mb-0">Nenhum endereço cadastrado.</p>

                    @endif

                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="mb-0">Comodidades</h5>
                </div>

                <div class="card-body p-4">

                    @forelse($hospedagem->comodidades as $comodidade)

                        <span class="badge bg-info text-dark me-2 mb-2">
                            {{ $comodidade->nome }}
                        </span>

                    @empty

                        <p class="text-muted mb-0">
                            Nenhuma comodidade cadastrada.
                        </p>

                    @endforelse

                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="mb-0">Preços por período</h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-striped align-middle mb-0">

                            <thead class="table-dark">
                            <tr>
                                <th>Data inicial</th>
                                <th>Data final</th>
                                <th>Valor da diária</th>
                            </tr>
                            </thead>

                            <tbody>

                            @forelse($hospedagem->precos as $preco)

                                <tr>
                                    <td>{{ $preco->data_inicio->format('d/m/Y') }}</td>
                                    <td>{{ $preco->data_fim->format('d/m/Y') }}</td>
                                    <td>R$ {{ number_format((float) $preco->valor_diaria, 2, ',', '.') }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">
                                        Nenhum preço cadastrado.
                                    </td>
                                </tr>

                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">

                <a href="{{ route('hospedagens') }}" class="btn btn-outline-secondary">
                    Voltar
                </a>

                @if(auth()->check() && (auth()->user()->tipo === 'admin' || auth()->id() == $hospedagem->usuario_id))

                    <a href="{{ route('hospedagens.edit', $hospedagem->id) }}" class="btn btn-warning">
                        Editar Hospedagem
                    </a>

                @endif

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
