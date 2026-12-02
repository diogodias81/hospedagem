<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes da Avaliação</title>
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
                <a class="nav-link active" href="{{ route('avaliacoes') }}">Avaliações</a>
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
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Sair
                    </button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            @auth
                @if(session('sucesso'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('sucesso') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <h2 class="mb-4 text-center fw-bold text-primary">
                    Detalhes da Avaliação
                </h2>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Avaliação #{{ $avaliacao->id }}</h5>

                        @php
                            $descricoesNota = [
                                1 => 'Muito ruim',
                                2 => 'Ruim',
                                3 => 'Regular',
                                4 => 'Bom',
                                5 => 'Excelente',
                            ];
                        @endphp

                        <span class="badge bg-light text-primary fs-6">
                            {{ $avaliacao->nota }}/5 -
                            {{ $descricoesNota[$avaliacao->nota] ?? 'Sem classificação' }}
                        </span>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted mb-1">
                                Reserva
                            </label>
                            <p class="fs-6 mb-0">
                                Reserva #{{ $avaliacao->reserva_id }}
                                -
                                {{ data_get($avaliacao, 'reserva.hospedagem.titulo', 'Hospedagem não informada') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted mb-1">
                                Avaliado por
                            </label>
                            <p class="fs-6 mb-0">
                                {{ data_get($avaliacao, 'reserva.usuario.nome', 'Usuário não identificado') }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted mb-1">
                                Data da Avaliação
                            </label>
                            <p class="fs-6 mb-0">
                                {{ $avaliacao->created_at
                                    ? $avaliacao->created_at->format('d/m/Y H:i')
                                    : 'Não informada' }}
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted mb-1">
                                Comentário
                            </label>

                            <div class="p-3 bg-light rounded border">
                                {{ $avaliacao->comentario ?: 'Nenhum comentário informado.' }}
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('avaliacoes') }}" class="btn btn-secondary">
                                Voltar
                            </a>

                            @if((int) auth()->id() === (int) data_get($avaliacao, 'reserva.usuario_id'))
                                <a href="{{ route('reservas') }}" class="btn btn-outline-primary">
                                    Minhas Reservas
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            @endauth

            @guest
                <div class="alert alert-warning text-center shadow-sm">
                    <h5>Acesso restrito</h5>
                    <p class="mb-3">
                        Você precisa entrar na sua conta para visualizar os detalhes da avaliação.
                    </p>

                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Fazer login
                    </a>
                </div>
            @endguest

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
