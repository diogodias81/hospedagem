
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preços Cadastrados</title>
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
            <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Preços das Hospedagens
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
                    <h5 class="mb-0">Lista de Preços</h5>

                    <a href="{{ route('precos.create') }}" class="btn btn-light btn-sm fw-semibold">
                        Novo Preço
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle mb-0">

                            <thead class="table-dark">
                            <tr>
                                <th class="py-3">ID</th>
                                <th class="py-3">Hospedagem</th>
                                <th class="py-3">Data Inicial</th>
                                <th class="py-3">Data Final</th>
                                <th class="py-3">Valor da Diária</th>
                                <th class="py-3 text-end pe-3">Ações</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($precos as $preco)
                                <tr>
                                    <td class="ps-3">{{ $preco->id }}</td>

                                    <td class="fw-semibold">
                                        {{ $preco->hospedagem->titulo ?? 'Não informado' }}
                                    </td>

                                    <td>
                                        {{ $preco->data_inicio->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ $preco->data_fim->format('d/m/Y') }}
                                    </td>

                                    <td class="fw-semibold text-success">
                                        R$ {{ number_format((float) $preco->valor_diaria, 2, ',', '.') }}
                                    </td>

                                    <td class="text-end pe-3">

                                        <a href="{{ route('precos.show', $preco->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Ver
                                        </a>

                                        <a href="{{ route('precos.edit', $preco->id) }}"
                                           class="btn btn-sm btn-warning text-dark">
                                            Editar
                                        </a>

                                        <form action="{{ route('precos.destroy', $preco->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Deseja realmente excluir este preço?');">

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
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        Nenhum preço cadastrado até o momento.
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
