<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes do Endereço</title>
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
                Detalhes do Endereço
            </h2>

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Endereço da Hospedagem</h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <strong>ID:</strong>
                        <p>{{ $endereco->id }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Hospedagem:</strong>
                        <p>{{ $endereco->hospedagem->titulo ?? 'Não informado' }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Rua:</strong>
                        <p>{{ $endereco->rua }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <strong>Número:</strong>
                            <p>{{ $endereco->numero }}</p>
                        </div>

                        <div class="col-md-8 mb-3">
                            <strong>Bairro:</strong>
                            <p>{{ $endereco->bairro }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Cidade:</strong>
                            <p>{{ $endereco->cidade }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Estado:</strong>
                            <p>{{ $endereco->estado }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>País:</strong>
                            <p>{{ $endereco->pais }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>CEP:</strong>
                            <p>{{ $endereco->cep }}</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">

                        <a href="{{ route('enderecos') }}" class="btn btn-outline-secondary">
                            Voltar
                        </a>

                        <a href="{{ route('enderecos.edit', $endereco->id) }}" class="btn btn-warning text-dark">
                            Editar Endereço
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
