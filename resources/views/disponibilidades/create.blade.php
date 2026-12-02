<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Disponibilidade</title>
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
                <a class="nav-link" href="{{ route('avaliacoes') }}">Avaliações</a>
                <a class="nav-link active" href="{{ route('disponibilidades') }}">Disponibilidades</a>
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
                    <button type="submit" class="btn btn-outline-light btn-sm">Sair</button>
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
                    Cadastrar Disponibilidade
                </h2>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Nova Disponibilidade</h5>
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

                        @if($hospedagens->isEmpty())
                            <div class="alert alert-warning">
                                Não existem hospedagens disponíveis para cadastrar períodos.
                            </div>

                            <a href="{{ route('hospedagens') }}" class="btn btn-secondary">
                                Ver Hospedagens
                            </a>
                        @else
                            <form action="{{ route('disponibilidades.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="hospedagem_id" class="form-label fw-semibold">
                                        Hospedagem
                                    </label>

                                    <select
                                            name="hospedagem_id"
                                            id="hospedagem_id"
                                            class="form-select @error('hospedagem_id') is-invalid @enderror"
                                            required
                                    >
                                        <option value="">Selecione uma hospedagem</option>

                                        @foreach($hospedagens as $hospedagem)
                                            <option value="{{ $hospedagem->id }}"
                                                    {{ old('hospedagem_id') == $hospedagem->id ? 'selected' : '' }}>
                                                {{ $hospedagem->titulo }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('hospedagem_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="data_inicio" class="form-label fw-semibold">
                                        Data Inicial
                                    </label>

                                    <input
                                            type="date"
                                            name="data_inicio"
                                            id="data_inicio"
                                            class="form-control @error('data_inicio') is-invalid @enderror"
                                            value="{{ old('data_inicio') }}"
                                            required
                                    >

                                    @error('data_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="data_fim" class="form-label fw-semibold">
                                        Data Final
                                    </label>

                                    <input
                                            type="date"
                                            name="data_fim"
                                            id="data_fim"
                                            class="form-control @error('data_fim') is-invalid @enderror"
                                            value="{{ old('data_fim') }}"
                                            required
                                    >

                                    @error('data_fim')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label fw-semibold">
                                        Status da Disponibilidade
                                    </label>

                                    <select
                                            name="status"
                                            id="status"
                                            class="form-select @error('status') is-invalid @enderror"
                                            required
                                    >
                                        <option value="">Selecione o status</option>
                                        <option value="disponivel" {{ old('status') === 'disponivel' ? 'selected' : '' }}>
                                            Disponível
                                        </option>
                                        <option value="bloqueada" {{ old('status') === 'bloqueada' ? 'selected' : '' }}>
                                            Bloqueada
                                        </option>
                                    </select>

                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="alert alert-info">
                                    Cadastre o período em que a hospedagem estará disponível ou bloqueada para reservas.
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('disponibilidades') }}" class="btn btn-secondary">
                                        Voltar
                                    </a>

                                    <button type="submit" class="btn btn-primary">
                                        Cadastrar Disponibilidade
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
                    <p>Você precisa entrar na sua conta para cadastrar disponibilidades.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Fazer login</a>
                </div>
            @endguest

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
