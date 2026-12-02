@php
    use Illuminate\Support\Carbon;
@endphp
        <!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pagamentos Cadastrados</title>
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
        <div class="col-md-12">

            @auth
                <h2 class="mb-4 text-center fw-bold text-primary">
                    Pagamentos Cadastrados
                </h2>

                @if(session('sucesso'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm">
                        {{ session('sucesso') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('erro'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                        {{ session('erro') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Lista de Pagamentos</h5>

                        <a href="{{ route('pagamentos.create') }}" class="btn btn-light btn-sm fw-semibold">
                            Novo Pagamento
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table class="table table-striped table-hover align-middle mb-0">

                                <thead class="table-dark">
                                <tr>
                                    <th class="py-3">ID</th>
                                    <th class="py-3">Reserva</th>
                                    <th class="py-3">Valor</th>
                                    <th class="py-3">Método</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Data do Pagamento</th>
                                    <th class="py-3 text-end pe-3">Ações</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($pagamentos as $pagamento)
                                    <tr>
                                        <td class="ps-3">
                                            {{ $pagamento->id }}
                                        </td>

                                        <td>
                                            {{ $pagamento->reserva->id ?? 'Não informada' }}
                                        </td>

                                        <td class="fw-semibold">
                                            R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}
                                        </td>

                                        <td>
                                            {{ ucfirst($pagamento->metodo ?? 'Não informado') }}
                                        </td>

                                        <td>
                                            @switch($pagamento->status)
                                                @case('aprovado')
                                                    <span class="badge bg-success">Aprovado</span>
                                                    @break

                                                @case('pendente')
                                                    <span class="badge bg-warning text-dark">Pendente</span>
                                                    @break

                                                @case('recusado')
                                                    <span class="badge bg-danger">Recusado</span>
                                                    @break

                                                @case('estornado')
                                                    <span class="badge bg-secondary">Estornado</span>
                                                    @break

                                                @default
                                                    <span class="badge bg-dark">
                                                        {{ ucfirst($pagamento->status) }}
                                                    </span>
                                            @endswitch
                                        </td>

                                        <td>
                                            {{ $pagamento->data_pagamento
                                                ? Carbon::parse($pagamento->data_pagamento)->format('d/m/Y')
                                                : 'Não informado' }}
                                        </td>

                                        <td class="text-end pe-3">
                                            <a href="{{ route('pagamentos.show', $pagamento->id) }}"
                                               class="btn btn-sm btn-primary">
                                                Ver
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            Nenhum pagamento cadastrado até o momento.
                                        </td>
                                    </tr>
                                @endforelse
                                </tbody>

                            </table>

                        </div>
                    </div>
                </div>
            @endauth

            @guest
                <div class="alert alert-warning text-center shadow-sm">
                    <h5>Acesso restrito</h5>
                    <p class="mb-3">Você precisa entrar na sua conta para visualizar os pagamentos.</p>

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
