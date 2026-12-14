<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Compras e Vendas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        body { padding-top: 5rem; padding-bottom: 2rem; }
        .table td, .table th { vertical-align: middle; }
        .acoes { white-space: nowrap; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">Compras e Vendas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Cadastros</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('categoria/listar') }}">Categorias</a></li>
                                <li><a class="dropdown-item" href="{{ url('produto/listar') }}">Produtos</a></li>
                                <li><a class="dropdown-item" href="{{ url('fornecedor/listar') }}">Fornecedores</a></li>
                                <li><a class="dropdown-item" href="{{ url('cliente/listar') }}">Clientes</a></li>
                                <li><a class="dropdown-item" href="{{ url('forma_pagamento/listar') }}">Formas de pagamento</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('compra/listar') }}">Compras</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('venda/listar') }}">Vendas</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Financeiro</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('conta_pagar/listar') }}">Contas a pagar</a></li>
                                <li><a class="dropdown-item" href="{{ url('conta_receber/listar') }}">Contas a receber</a></li>
                                <li><a class="dropdown-item" href="{{ url('conta_receber/relatorio') }}">Relatório de contas a receber</a></li>
                            </ul>
                        </li>
                    @endauth
                </ul>
                @auth
                    <span class="navbar-text me-3">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm" type="submit">Sair</button>
                    </form>
                @endauth
                @guest
                    <a class="btn btn-outline-light btn-sm me-2" href="{{ url('login') }}">Entrar</a>
                    <a class="btn btn-light btn-sm" href="{{ url('register') }}">Criar usuário</a>
                @endguest
            </div>
        </div>
    </nav>
    <main class="container">
        @if (session('sucesso'))
            <div class="alert alert-success">{{ session('sucesso') }}</div>
        @endif
        @if (session('erro'))
            <div class="alert alert-danger">{{ session('erro') }}</div>
        @endif
        @if (session('aviso'))
            <div class="alert alert-warning">{{ session('aviso') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul></div>
        @endif
        <div class="bg-body-tertiary p-4 rounded">
            @yield('conteudo')
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
