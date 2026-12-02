<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar Usuário - Hospedagens</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 p-3 rounded">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('hospedagens') }}">
            Hospedagens
        </a>
        <!doctype html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Cadastrar Usuário - Hospedagens</title>

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>

        <body class="container mt-5">

        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 p-3 rounded">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('hospedagens') }}">
                    Hospedagens
                </a>

                <div class="navbar-nav">
                    <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                    <a class="nav-link active" href="{{ route('usuarios.create') }}">Cadastrar-se</a>
                </div>
            </div>
        </nav>

        <div class="container py-4">

            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-6">

                    <h2 class="mb-4 text-center fw-bold text-primary">
                        Criar minha conta
                    </h2>

                    <p class="text-center text-muted mb-4">
                        Preencha seus dados para se cadastrar na plataforma.
                    </p>

                    @if(session('sucesso'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm">
                            {{ session('sucesso') }}

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                            @foreach($errors->all() as $erro)
                                <div>{{ $erro }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="card shadow-sm border-0">

                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0">Cadastro de Usuário</h5>
                        </div>

                        <div class="card-body bg-white p-4">

                            <form action="{{ route('usuarios.store') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label for="nome" class="form-label fw-semibold">
                                        Nome completo
                                    </label>

                                    <input
                                            type="text"
                                            class="form-control @error('nome') is-invalid @enderror"
                                            id="nome"
                                            name="nome"
                                            value="{{ old('nome') }}"
                                            placeholder="Digite seu nome completo"
                                            required
                                            maxlength="255"
                                    >

                                    @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label fw-semibold">
                                        E-mail
                                    </label>

                                    <input
                                            type="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            placeholder="Digite seu e-mail"
                                            autocomplete="email"
                                            required
                                    >

                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="tipo" class="form-label fw-semibold">
                                        Tipo de conta
                                    </label>

                                    <select
                                            name="tipo"
                                            id="tipo"
                                            class="form-select @error('tipo') is-invalid @enderror"
                                            required
                                    >
                                        <option value="">Selecione o tipo de conta</option>

                                        <option value="usuario" {{ old('tipo', 'usuario') === 'usuario' ? 'selected' : '' }}>
                                            Usuário
                                        </option>

                                        <option value="anfitriao" {{ old('tipo') === 'anfitriao' ? 'selected' : '' }}>
                                            Anfitrião
                                        </option>
                                    </select>

                                    @error('tipo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        Usuários realizam reservas. Anfitriões podem cadastrar e gerenciar suas próprias hospedagens.
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label for="senha" class="form-label fw-semibold">
                                        Senha
                                    </label>

                                    <input
                                            type="password"
                                            class="form-control @error('senha') is-invalid @enderror"
                                            id="senha"
                                            name="senha"
                                            placeholder="Digite sua senha"
                                            minlength="8"
                                            autocomplete="new-password"
                                            required
                                    >

                                    @error('senha')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <small class="text-muted">
                                        A senha deve possuir pelo menos 8 caracteres.
                                    </small>
                                </div>

                                <div class="mb-3">
                                    <label for="senha_confirmation" class="form-label fw-semibold">
                                        Confirmar senha
                                    </label>

                                    <input
                                            type="password"
                                            class="form-control"
                                            id="senha_confirmation"
                                            name="senha_confirmation"
                                            placeholder="Digite novamente sua senha"
                                            minlength="8"
                                            autocomplete="new-password"
                                            required
                                    >
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        Cadastrar
                                    </button>
                                </div>

                            </form>

                            <hr>

                            <div class="text-center">
                                <p class="mb-1 text-muted">
                                    Já possui uma conta?
                                </p>

                                <a href="{{ route('login') }}" class="text-primary fw-semibold">
                                    Faça login
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        </body>
        </html>


        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('hospedagens') }}">Hospedagens</a>
            <a class="nav-link" href="{{ route('login') }}">Login</a>
            <a class="nav-link active" href="{{ route('usuarios.create') }}">Cadastrar-se</a>
        </div>
    </div>
</nav>

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <h2 class="mb-4 text-center fw-bold text-primary">
                Criar minha conta
            </h2>

            <p class="text-center text-muted mb-4">
                Preencha seus dados para se cadastrar na plataforma.
            </p>

            @if(session('sucesso'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    {{ session('sucesso') }}

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

                    @foreach($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card shadow-sm border-0">

                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0">Cadastro de Usuário</h5>
                </div>

                <div class="card-body bg-white p-4">

                    <form action="{{ route('usuarios.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nome" class="form-label fw-semibold">
                                Nome completo
                            </label>

                            <input
                                    type="text"
                                    class="form-control @error('nome') is-invalid @enderror"
                                    id="nome"
                                    name="nome"
                                    value="{{ old('nome') }}"
                                    placeholder="Digite seu nome completo"
                                    required>

                            @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                E-mail
                            </label>

                            <input
                                    type="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="Digite seu e-mail"
                                    autocomplete="email"
                                    required>

                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label fw-semibold">
                                Senha
                            </label>

                            <input
                                    type="password"
                                    class="form-control @error('senha') is-invalid @enderror"
                                    id="senha"
                                    name="senha"
                                    placeholder="Digite sua senha"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required>

                            @error('senha')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                A senha deve possuir pelo menos 8 caracteres.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="senha_confirmation" class="form-label fw-semibold">
                                Confirmar senha
                            </label>

                            <input
                                    type="password"
                                    class="form-control"
                                    id="senha_confirmation"
                                    name="senha_confirmation"
                                    placeholder="Digite novamente sua senha"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                Cadastrar
                            </button>
                        </div>

                    </form>

                    <hr>

                    <div class="text-center">
                        <p class="mb-1 text-muted">
                            Já possui uma conta?
                        </p>

                        <a href="{{ route('login') }}" class="text-primary fw-semibold">
                            Faça login
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
