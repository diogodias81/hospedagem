
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes do Preço</title>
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
                Detalhes do Preço
            </h2>

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Informações do Preço</h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <strong>ID:</strong>
                        <p>{{ $preco->id }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Hospedagem:</strong>
                        <p>{{ $preco->hospedagem->titulo ?? 'Não informado' }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Data Inicial:</strong>
                        <p>{{ $preco->data_inicio->format('d/m/Y') }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Data Final:</strong>
                        <p>{{ $preco->data_fim->format('d/m/Y') }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Valor da Diária:</strong>
                        <h4 class="text-success">
                            R$ {{ number_format((float) $preco->valor_diaria, 2, ',', '.') }}
                        </h4>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mt-4">

                        <a href="{{ route('precos') }}" class="btn btn-outline-secondary">
                            Voltar
                        </a>

                        <a href="{{ route('precos.edit', $preco->id) }}" class="btn btn-warning text-dark">
                            Editar Preço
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
