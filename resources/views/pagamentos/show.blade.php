@php
    use Illuminate\Support\Carbon;
@endphp
        <!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes do Pagamento</title>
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
                <a class="nav-link active" href="{{ route('pagamentos') }}">Pagamentos</a>
                <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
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
        <div class="col-md-8">

            @auth
                <h2 class="mb-4 text-center fw-bold text-primary">
                    Detalhes do Pagamento
                </h2>

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Informações do Pagamento</h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold">
                                    Código do Pagamento
                                </label>
                                <p class="fs-5">{{ $pagamento->id }}</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold">
                                    Código da Reserva
                                </label>
                                <p class="fs-5">
                                    {{ $pagamento->reserva->id ?? 'Não informado' }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Hospedagem
                            </label>
                            <p class="fs-5">
                                {{ $pagamento->reserva->hospedagem->titulo ?? 'Não informada' }}
                            </p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold">
                                    Valor do Pagamento
                                </label>
                                <p class="fs-4 fw-bold text-success">
                                    R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-muted fw-semibold">
                                    Método de Pagamento
                                </label>
                                <p class="fs-5">
                                    {{ ucfirst($pagamento->metodo ?? 'Não informado') }}
                                </p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Status do Pagamento
                            </label>

                            <p>
                                @switch($pagamento->status)
                                    @case('aprovado')
                                        <span class="badge bg-success fs-6">Aprovado</span>
                                        @break

                                    @case('pendente')
                                        <span class="badge bg-warning text-dark fs-6">Pendente</span>
                                        @break

                                    @case('recusado')
                                        <span class="badge bg-danger fs-6">Recusado</span>
                                        @break

                                    @case('estornado')
                                        <span class="badge bg-secondary fs-6">Estornado</span>
                                        @break

                                    @default
                                        <span class="badge bg-dark fs-6">
                                            {{ ucfirst($pagamento->status) }}
                                        </span>
                                @endswitch
                            </p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">
                                Data do Pagamento
                            </label>

                            <p class="fs-5">
                                {{ $pagamento->data_pagamento
                                    ? Carbon::parse($pagamento->data_pagamento)->format('d/m/Y')
                                    : 'Não informado' }}
                            </p>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('pagamentos') }}" class="btn btn-secondary">
                                Voltar
                            </a>

                            <a href="{{ route('reservas.show', $pagamento->reserva_id) }}"
                               class="btn btn-primary">
                                Ver Reserva
                            </a>
                        </div>

                    </div>
                </div>
            @endauth

            @guest
                <div class="alert alert-warning text-center shadow-sm">
                    <h5>Acesso restrito</h5>
                    <p class="mb-3">Você precisa entrar na sua conta para visualizar os detalhes do pagamento.</p>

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
