@extends('template')

@section('conteudo')
    <h1>Cadastro de Cliente</h1>
    @if ($cliente->foto)
        <img class="mb-3 rounded" src="{{ url('cliente/foto/'.$cliente->id) }}" alt="Foto do cliente" style="width:120px;height:120px;object-fit:cover">
    @endif
    <form method="POST" enctype="multipart/form-data" action="{{ url('cliente/salvar') }}">
        @csrf
        <input type="hidden" name="id" value="{{ $cliente->id }}">
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label" for="nome">Nome</label><input class="form-control" id="nome" name="nome" value="{{ old('nome', $cliente->nome) }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label" for="documento">Documento</label><input class="form-control" id="documento" name="documento" value="{{ old('documento', $cliente->documento) }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label" for="email">E-mail</label><input type="email" class="form-control" id="email" name="email" value="{{ old('email', $cliente->email) }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label" for="telefone">Telefone</label><input class="form-control" id="telefone" name="telefone" value="{{ old('telefone', $cliente->telefone) }}"></div>
            <div class="col-md-8 mb-3"><label class="form-label" for="endereco">Endere�o</label><input class="form-control" id="endereco" name="endereco" value="{{ old('endereco', $cliente->endereco) }}"></div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="categoria_id">Categoria</label>
                <select class="form-select" name="categoria_id" id="categoria_id">
                    <option value="">Selecione</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ $categoria->id == old('categoria_id', $cliente->categoria_id) ? 'selected' : '' }}>{{ $categoria->descricao }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3"><label class="form-label" for="arquivo">Foto (opcional, at� 2 MB)</label><input class="form-control" type="file" id="arquivo" name="arquivo" accept="image/*"></div>
        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-secondary" href="{{ url('cliente/listar') }}">Voltar</a>
    </form>
@endsection
