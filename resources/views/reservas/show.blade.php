<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes da Reserva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">Hospedagens</a>

        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link active" href="{{ route('reservas') }}">Reservas</a>
            <a class="nav-link" href="{{ route('pagamentos') }}">Pagamentos</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Detalhes da Reserva
            </h2>

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">
                        Reserva #{{ $reserva->id }}
                    </h5>
                </div>

                <div class="card-body p-4">

                    <div class="mb-3">
                        <strong>Hóspede:</strong>
                        <p>{{ $reserva->usuario->nome ?? 'Não informado' }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Hospedagem:</strong>
                        <p>{{ $reserva->hospedagem->titulo ?? 'Não informado' }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Data de Entrada:</strong>
                            <p>{{ $reserva->data_entrada->format('d/m/Y') }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <strong>Data de Saída:</strong>
                            <p>{{ $reserva->data_saida->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Quantidade de Hóspedes:</strong>
                        <p>{{ $reserva->quantidade_hospedes }}</p>
                    </div>

                    <div class="mb-3">
                        <strong>Valor Total:</strong>
                        <h4 class="text-success">
                            R$ {{ number_format((float) $reserva->valor_total, 2, ',', '.') }}
                        </h4>
                    </div>

                    <div class="mb-3">
                        <strong>Status:</strong>

                        @if($reserva->status === 'pendente')
                            <span class="badge bg-warning text-dark">Pendente</span>
                        @elseif($reserva->status === 'confirmada')
                            <span class="badge bg-success">Confirmada</span>
                        @elseif($reserva->status === 'cancelada')
                            <span class="badge bg-danger">Cancelada</span>
                        @elseif($reserva->status === 'concluida')
                            <span class="badge bg-primary">Concluída</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>Data da Reserva:</strong>
                        <p>{{ $reserva->created_at?->format('d/m/Y H:i') }}</p>
                    </div>

                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-secondary text-white py-3">
                    <h5 class="mb-0">Pagamentos</h5>
                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-striped align-middle mb-0">

                            <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Método</th>
                                <th>Valor</th>
                                <th>Status</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse($reserva->pagamentos as $pagamento)
                                <tr>
                                    <td>{{ $pagamento->id }}</td>
                                    <td>{{ $pagamento->metodo }}</td>
                                    <td>
                                        R$ {{ number_format((float) $pagamento->valor, 2, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($pagamento->status === 'aprovado')
                                            <span class="badge bg-success">Aprovado</span>
                                        @elseif($pagamento->status === 'recusado')
                                            <span class="badge bg-danger">Recusado</span>
                                        @elseif($pagamento->status === 'estornado')
                                            <span class="badge bg-secondary">Estornado</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pendente</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">
                                        Nenhum pagamento registrado.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">

                <a href="{{ route('reservas') }}" class="btn btn-outline-secondary">
                    Voltar
                </a>

                @if(auth()->check() &&
                    (auth()->user()->tipo === 'admin' || auth()->id() == $reserva->usuario_id) &&
                    !in_array($reserva->status, ['cancelada', 'concluida']))

                    <form action="{{ route('reservas.destroy', $reserva->id) }}"
                          method="POST"
                          onsubmit="return confirm('Deseja realmente cancelar esta reserva?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Cancelar Reserva
                        </button>

                    </form>

                @endif

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
