<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes do Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link active" href="{{ route('usuarios') }}">Usuários</a>
            <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Detalhes do Usuário
            </h2>

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">{{ $usuario->nome }}</h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <strong>ID:</strong>
                        <p>{{ $usuario->id }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Nome completo:</strong>
                        <p>{{ $usuario->nome }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>E-mail:</strong>
                        <p>{{ $usuario->email }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Tipo de conta:</strong>
                        <p>
                            @if($usuario->tipo === 'admin')
                                <span class="badge bg-danger">Administrador</span>
                            @elseif($usuario->tipo === 'anfitriao')
                                <span class="badge bg-success">Anfitrião</span>
                            @else
                                <span class="badge bg-primary">Usuário</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <strong>Data de cadastro:</strong>
                        <p>
                            {{ $usuario->created_at?->format('d/m/Y H:i') ?? 'Não informado' }}
                        </p>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">

                        <a href="{{ route('usuarios') }}" class="btn btn-outline-secondary">
                            Voltar
                        </a>

                        <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-warning text-dark">
                            Editar Usuário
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
