<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospedagens</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">
            Hospedagens
        </a>

        <div class="navbar-nav">
            <a class="nav-link active" href="{{ route('hospedagens') }}">Hospedagens</a>

            @auth
                <a class="nav-link" href="{{ route('enderecos') }}">Endereços</a>
                <a class="nav-link" href="{{ route('comodidades') }}">Comodidades</a>
                <a class="nav-link" href="{{ route('precos') }}">Preços</a>
                <a class="nav-link" href="{{ route('reservas') }}">Reservas</a>
                <a class="nav-link" href="{{ route('pagamentos') }}">Pagamentos</a>
                <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
            @endauth

            @guest
                <a class="nav-link" href="{{ route('login') }}">Entrar</a>
                <a class="nav-link" href="{{ route('usuarios.create') }}">Cadastrar</a>
            @endguest
        </div>

        @auth
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    {{ data_get(auth()->user(), 'nome') }}
                </span>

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

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-12">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Hospedagens Cadastradas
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
                    <h5 class="mb-0">Lista de Hospedagens</h5>

                    @auth
                        @if(auth()->user()->tipo === 'anfitriao')
                            <a href="{{ route('hospedagens.create') }}" class="btn btn-light btn-sm fw-semibold">
                                Nova Hospedagem
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle mb-0">

                            <thead class="table-dark">
                            <tr>
                                <th class="py-3">ID</th>
                                <th class="py-3">Título</th>
                                <th class="py-3">Tipo</th>
                                <th class="py-3">Cidade</th>
                                <th class="py-3">Hóspedes</th>
                                <th class="py-3">Anfitrião</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-end pe-3">Ações</th>
                            </tr>
                            </thead>

                            <tbody>

                            @forelse($hospedagens as $hospedagem)

                                <tr>
                                    <td class="ps-3">
                                        {{ $hospedagem->id }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $hospedagem->titulo }}
                                    </td>

                                    <td>
                                        {{ $hospedagem->tipo_propriedade }}
                                    </td>

                                    <td>
                                        {{ $hospedagem->endereco->cidade ?? 'Não informado' }}
                                    </td>

                                    <td>
                                        {{ $hospedagem->capacidade_hospedes }}
                                    </td>

                                    <td>
                                        {{ data_get($hospedagem, 'usuario.nome', 'Não informado') }}
                                    </td>

                                    <td>
                                        @if($hospedagem->ativo)
                                            <span class="badge bg-success">Ativa</span>
                                        @else
                                            <span class="badge bg-danger">Inativa</span>
                                        @endif
                                    </td>

                                    <td class="text-end pe-3">

                                        <a href="{{ route('hospedagens.show', $hospedagem->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Ver
                                        </a>

                                        @auth
                                            @if(
                                                auth()->user()->tipo === 'admin' ||
                                                (
                                                    auth()->user()->tipo === 'anfitriao' &&
                                                    auth()->id() == $hospedagem->usuario_id
                                                )
                                            )

                                                <a href="{{ route('hospedagens.edit', $hospedagem->id) }}"
                                                   class="btn btn-sm btn-warning text-dark">
                                                    Editar
                                                </a>

                                                <form action="{{ route('hospedagens.destroy', $hospedagem->id) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Deseja realmente excluir esta hospedagem?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Excluir
                                                    </button>

                                                </form>

                                            @endif
                                        @endauth

                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Nenhuma hospedagem cadastrada até o momento.
                                    </td>
                                </tr>

                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
