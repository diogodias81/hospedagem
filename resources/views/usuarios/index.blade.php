<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários Cadastrados</title>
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
            <a class="nav-link" href="{{ route('comodidades') }}">Comodidades</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Usuários Cadastrados
            </h2>

            @if(session('sucesso'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    {{ session('sucesso') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Lista de Usuários</h5>

                    <a href="{{ route('usuarios.create') }}" class="btn btn-light btn-sm fw-semibold">
                        Novo Usuário
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle mb-0">

                            <thead class="table-dark">
                            <tr>
                                <th class="py-3">ID</th>
                                <th class="py-3">Nome</th>
                                <th class="py-3">E-mail</th>
                                <th class="py-3">Tipo</th>
                                <th class="py-3 text-end pe-3">Ações</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($usuarios as $usuario)
                                <tr>
                                    <td class="ps-3">{{ $usuario->id }}</td>

                                    <td class="fw-semibold">
                                        {{ $usuario->nome }}
                                    </td>

                                    <td>{{ $usuario->email }}</td>

                                    <td>
                                        @if($usuario->tipo === 'admin')
                                            <span class="badge bg-danger">Administrador</span>
                                        @elseif($usuario->tipo === 'anfitriao')
                                            <span class="badge bg-success">Anfitrião</span>
                                        @else
                                            <span class="badge bg-primary">Usuário</span>
                                        @endif
                                    </td>

                                    <td class="text-end pe-3">

                                        <a href="{{ route('usuarios.show', $usuario->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Ver
                                        </a>

                                        <a href="{{ route('usuarios.edit', $usuario->id) }}"
                                           class="btn btn-sm btn-warning text-dark">
                                            Editar
                                        </a>

                                        <form action="{{ route('usuarios.destroy', $usuario->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Deseja realmente excluir este usuário?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Excluir
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        Nenhum usuário cadastrado até o momento.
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
