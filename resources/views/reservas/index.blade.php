<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservas Cadastradas</title>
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
            <a class="nav-link" href="{{ route('precos') }}">Preços</a>
            <a class="nav-link active" href="{{ route('reservas') }}">Reservas</a>
            <a class="nav-link" href="{{ route('pagamentos') }}">Pagamentos</a>
            <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Reservas Cadastradas
            </h2>

            @if(session('sucesso'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    {{ session('sucesso') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Lista de Reservas</h5>

                    <a href="{{ route('reservas.create') }}" class="btn btn-light btn-sm fw-semibold">
                        Nova Reserva
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover align-middle mb-0">

                            <thead class="table-dark">
                            <tr>
                                <th class="py-3">ID</th>
                                <th class="py-3">Hóspede</th>
                                <th class="py-3">Hospedagem</th>
                                <th class="py-3">Entrada</th>
                                <th class="py-3">Saída</th>
                                <th class="py-3">Hóspedes</th>
                                <th class="py-3">Valor Total</th>
                                <th class="py-3">Status</th>
                                <th class="py-3 text-end pe-3">Ações</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($reservas as $reserva)
                                <tr>
                                    <td class="ps-3">{{ $reserva->id }}</td>

                                    <td>
                                        {{ $reserva->usuario->nome ?? 'Não informado' }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $reserva->hospedagem->titulo ?? 'Não informado' }}
                                    </td>

                                    <td>
                                        {{ $reserva->data_entrada->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        {{ $reserva->data_saida->format('d/m/Y') }}
                                    </td>

                                    <td>{{ $reserva->quantidade_hospedes }}</td>

                                    <td class="fw-semibold text-success">
                                        R$ {{ number_format((float) $reserva->valor_total, 2, ',', '.') }}
                                    </td>

                                    <td>
                                        @if($reserva->status === 'pendente')
                                            <span class="badge bg-warning text-dark">Pendente</span>
                                        @elseif($reserva->status === 'confirmada')
                                            <span class="badge bg-success">Confirmada</span>
                                        @elseif($reserva->status === 'cancelada')
                                            <span class="badge bg-danger">Cancelada</span>
                                        @elseif($reserva->status === 'concluida')
                                            <span class="badge bg-primary">Concluída</span>
                                        @endif
                                    </td>

                                    <td class="text-end pe-3">

                                        <a href="{{ route('reservas.show', $reserva->id) }}"
                                           class="btn btn-sm btn-primary">
                                            Ver
                                        </a>

                                        @if(auth()->check() &&
                                            (auth()->user()->tipo === 'admin' ||
                                            auth()->id() == $reserva->usuario_id) &&
                                            !in_array($reserva->status, ['cancelada', 'concluida']))

                                            <form action="{{ route('reservas.destroy', $reserva->id) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Deseja realmente cancelar esta reserva?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Cancelar
                                                </button>
                                            </form>

                                        @endif

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        Nenhuma reserva cadastrada até o momento.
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
