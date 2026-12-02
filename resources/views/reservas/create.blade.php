<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Realizar Reserva</title>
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
        <div class="col-md-7">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Realizar Reserva
            </h2>

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Dados da Reserva</h5>
                </div>

                <div class="card-body p-4">

                    @if($hospedagens->isEmpty())

                        <div class="alert alert-warning">
                            Nenhuma hospedagem ativa está disponível para reserva.
                        </div>

                        <a href="{{ route('hospedagens') }}" class="btn btn-outline-secondary">
                            Voltar para Hospedagens
                        </a>

                    @else

                        <form action="{{ route('reservas.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="hospedagem_id" class="form-label fw-semibold">
                                    Selecione a Hospedagem
                                </label>

                                <select
                                        class="form-select @error('hospedagem_id') is-invalid @enderror"
                                        id="hospedagem_id"
                                        name="hospedagem_id"
                                        required>

                                    <option value="">Escolha uma hospedagem</option>

                                    @foreach($hospedagens as $hospedagem)
                                        <option value="{{ $hospedagem->id }}"
                                                @selected(old('hospedagem_id') == $hospedagem->id)>
                                            {{ $hospedagem->titulo }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('hospedagem_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="data_entrada" class="form-label fw-semibold">
                                        Data de Entrada
                                    </label>

                                    <input
                                            type="date"
                                            class="form-control @error('data_entrada') is-invalid @enderror"
                                            id="data_entrada"
                                            name="data_entrada"
                                            value="{{ old('data_entrada') }}"
                                            min="{{ now()->toDateString() }}"
                                            required>

                                    @error('data_entrada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="data_saida" class="form-label fw-semibold">
                                        Data de Saída
                                    </label>

                                    <input
                                            type="date"
                                            class="form-control @error('data_saida') is-invalid @enderror"
                                            id="data_saida"
                                            name="data_saida"
                                            value="{{ old('data_saida') }}"
                                            min="{{ now()->toDateString() }}"
                                            required>

                                    @error('data_saida')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="quantidade_hospedes" class="form-label fw-semibold">
                                    Quantidade de Hóspedes
                                </label>

                                <input
                                        type="number"
                                        class="form-control @error('quantidade_hospedes') is-invalid @enderror"
                                        id="quantidade_hospedes"
                                        name="quantidade_hospedes"
                                        value="{{ old('quantidade_hospedes', 1) }}"
                                        min="1"
                                        required>

                                @error('quantidade_hospedes')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                O valor total será calculado automaticamente pelo sistema
                                com base no preço da hospedagem e no período escolhido.
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">

                                <button type="submit" class="btn btn-success px-4">
                                    Confirmar Reserva
                                </button>

                                <a href="{{ route('reservas') }}" class="btn btn-outline-secondary">
                                    Cancelar
                                </a>

                            </div>

                        </form>

                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const entrada = document.getElementById('data_entrada');
    const saida = document.getElementById('data_saida');

    entrada?.addEventListener('change', function () {
        saida.min = this.value;

        if (saida.value && saida.value <= this.value) {
            saida.value = '';
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
