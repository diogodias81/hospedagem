<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes da Disponibilidade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>

            @auth
                <a class="nav-link" href="{{ route('enderecos') }}">Endereços</a>
                <a class="nav-link" href="{{ route('comodidades') }}">Comodidades</a>
                <a class="nav-link" href="{{ route('precos') }}">Preços</a>
                <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
                <a class="nav-link" href="{{ route('pagamentos') }}">Pagamentos</a>
                <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
                <a class="nav-link active" href="{{ route('disponibilidades') }}">Disponibilidades</a>
            @endauth

            @guest
                <a class="nav-link" href="{{ route('login') }}">Entrar</a>
                <a class="nav-link" href="{{ route('usuarios.create') }}">Cadastrar</a>
            @endguest
        </div>

        @auth
            <div class="d-flex align-items-center">
                <span class="text-white me-3">{{ data_get(auth()->user(), 'nome') }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Sair</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @auth
                <h2 class="mb-4 text-center fw-bold text-primary">
                    Detalhes da Disponibilidade
                </h2>

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">
                            Disponibilidade #{{ $disponibilidade->id }}
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">
                                Hospedagem
                            </label>

                            <p class="fs-5 fw-semibold">
                                {{ $disponibilidade->hospedagem->titulo ?? 'Não informada' }}
                            </p>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold">
                                    Data Inicial
                                </label>

                                <p class="fs-5">
                                    {{ $disponibilidade->data_inicio->format('d/m/Y') }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold">
                                    Data Final
                                </label>

                                <p class="fs-5">
                                    {{ $disponibilidade->data_fim->format('d/m/Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">
                                Status da Disponibilidade
                            </label>

                            <p>
                                @if($disponibilidade->status === 'disponivel')
                                    <span class="badge bg-success fs-6">Disponível</span>
                                @else
                                    <span class="badge bg-danger fs-6">Bloqueada</span>
                                @endif
                            </p>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('disponibilidades') }}" class="btn btn-secondary">
                                Voltar
                            </a>

                            <a href="{{ route('disponibilidades.edit', $disponibilidade->id) }}"
                               class="btn btn-warning text-dark">
                                Editar Disponibilidade
                            </a>
                        </div>

                    </div>
                </div>
            @endauth

            @guest
                <div class="alert alert-warning text-center shadow-sm">
                    <h5>Acesso restrito</h5>
                    <p>Você precisa entrar na sua conta para visualizar os detalhes.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Fazer login</a>
                </div>
            @endguest

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
