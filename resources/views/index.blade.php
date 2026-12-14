@extends('template')

@section('conteudo')
    <h1>Sistema de Compras e Vendas</h1>
    <p>Cadastro de produtos, controle de estoque e acompanhamento de pagamentos.</p>
    @auth
        <div class="row g-3">
            <div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h4">Compras</h2><p>Registre os produtos recebidos e gere as contas a pagar.</p><a class="btn btn-primary" href="{{ url('compra/novo') }}">Nova compra</a><a class="btn btn-outline-primary" href="{{ url('compra/listar') }}">Consultar</a></div></div></div>
            <div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h4">Vendas</h2><p>Venda os produtos em estoque e gere as contas a receber.</p><a class="btn btn-primary" href="{{ url('venda/novo') }}">Nova venda</a><a class="btn btn-outline-primary" href="{{ url('venda/listar') }}">Consultar</a></div></div></div>
            <div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h4">Cadastros</h2><p>Prepare as categorias, produtos, pessoas e condições de pagamento.</p><a href="{{ url('produto/listar') }}">Produtos</a> · <a href="{{ url('cliente/listar') }}">Clientes</a> · <a href="{{ url('fornecedor/listar') }}">Fornecedores</a> · <a href="{{ url('forma_pagamento/listar') }}">Formas de pagamento</a></div></div></div>
            <div class="col-md-6"><div class="card h-100"><div class="card-body"><h2 class="h4">Financeiro</h2><p>Registre os pagamentos e consulte os totais das vendas.</p><a href="{{ url('conta_pagar/listar') }}">Contas a pagar</a> · <a href="{{ url('conta_receber/listar') }}">Contas a receber</a> · <a href="{{ url('conta_receber/relatorio') }}">Relatório</a></div></div></div>
        </div>
    @else
        <a class="btn btn-primary" href="{{ url('login') }}">Entrar no sistema</a>
        <a class="btn btn-outline-primary" href="{{ url('register') }}">Criar usuário</a>
    @endauth
@endsection
