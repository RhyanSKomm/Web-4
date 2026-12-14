@extends('template')

@section('conteudo')
    <h1>Cadastro de Fornecedor</h1>

<form action='{{ url("fornecedor/salvar") }}' method="POST">
        @csrf

        <div class="row">
            <div class="col mb-3">
                <label for="id" class="form-label">ID</label>
                <input readonly type="text" class="form-control"
                    id="id" name="id" value="{{ $fornecedor->id }}">
            </div>

            <div class="col mb-3">
                <label for="nome" class="form-label">Nome</label>
                <input type="text" class="form-control"
                    id="nome" name="nome"
                    value="{{ old('nome', $fornecedor->nome) }}">
            </div>

            <div class="col mb-3">
                <label for="documento" class="form-label">Documento</label>
                <input type="text" class="form-control"
                    id="documento" name="documento"
                    value="{{ old('documento', $fornecedor->documento) }}">
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control"
                    id="email" name="email"
                    value="{{ old('email', $fornecedor->email) }}">
            </div>

            <div class="col mb-3">
                <label for="endereco" class="form-label">Endere�o</label>
                <input type="text" class="form-control"
                    id="endereco" name="endereco"
                    value="{{ old('endereco', $fornecedor->endereco) }}">
            </div>

            <div class="col mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="text" class="form-control"
                    id="telefone" name="telefone"
                    value="{{ old('telefone', $fornecedor->telefone) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a class="btn btn-secondary" href="{{ url('fornecedor/listar') }}">Voltar</a>
    </form>
@endsection
