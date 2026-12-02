<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Avaliação</title>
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
                <h2 class="mb-4 text-center fw-bold text-primary">
                    Cadastrar Avaliação
                </h2>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Nova Avaliação</h5>
                    </div>

                    <div class="card-body p-4">

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $erro)
                                        <li>{{ $erro }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if($reservas->isEmpty())
                            <div class="alert alert-warning">
                                Não existem reservas disponíveis para avaliação.
                            </div>

                            <a href="{{ route('reservas') }}" class="btn btn-secondary">
                                Ver Reservas
                            </a>
                        @else
                            <form action="{{ route('avaliacoes.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="reserva_id" class="form-label fw-semibold">
                                        Selecione a Reserva
                                    </label>

                                    <select
                                            name="reserva_id"
                                            id="reserva_id"
                                            class="form-select @error('reserva_id') is-invalid @enderror"
                                            required
                                    >
                                        <option value="">Selecione uma reserva</option>

                                        @foreach($reservas as $reserva)
                                            <option
                                                    value="{{ $reserva->id }}"
                                                    {{ old('reserva_id') == $reserva->id ? 'selected' : '' }}
                                            >
                                                Reserva #{{ $reserva->id }}
                                                -
                                                {{ $reserva->hospedagem->titulo ?? 'Hospedagem não informada' }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('reserva_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="nota" class="form-label fw-semibold">
                                        Nota da Avaliação
                                    </label>

                                    <select
                                            name="nota"
                                            id="nota"
                                            class="form-select @error('nota') is-invalid @enderror"
                                            required
                                    >
                                        <option value="">Selecione uma nota</option>
                                        <option value="1" {{ old('nota') == 1 ? 'selected' : '' }}>1 - Muito ruim</option>
                                        <option value="2" {{ old('nota') == 2 ? 'selected' : '' }}>2 - Ruim</option>
                                        <option value="3" {{ old('nota') == 3 ? 'selected' : '' }}>3 - Regular</option>
                                        <option value="4" {{ old('nota') == 4 ? 'selected' : '' }}>4 - Bom</option>
                                        <option value="5" {{ old('nota') == 5 ? 'selected' : '' }}>5 - Excelente</option>
                                    </select>

                                    @error('nota')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="comentario" class="form-label fw-semibold">
                                        Comentário
                                    </label>

                                    <textarea
                                            name="comentario"
                                            id="comentario"
                                            rows="4"
                                            maxlength="1000"
                                            class="form-control @error('comentario') is-invalid @enderror"
                                            placeholder="Conte como foi sua experiência..."
                                    >{{ old('comentario') }}</textarea>

                                    @error('comentario')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror

                                    <div class="form-text">
                                        Máximo de 1.000 caracteres.
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('avaliacoes') }}" class="btn btn-secondary">
                                        Voltar
                                    </a>

                                    <button type="submit" class="btn btn-primary">
                                        Cadastrar Avaliação
                                    </button>
                                </div>
                            </form>
                        @endif

                    </div>
                </div>
            @endauth

            @guest
                <div class="alert alert-warning text-center shadow-sm">
                    <h5>Acesso restrito</h5>
                    <p class="mb-3">
                        Você precisa entrar na sua conta para cadastrar avaliações.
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
