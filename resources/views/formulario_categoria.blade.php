@extends('template')

@section('conteudo')
<h1>Cadastro de Categoria</h1>

    <form action='{{ url("categoria/salvar") }}' method="POST">
        @csrf

        <div class="mb-3">
            <label for="id" class="form-label">ID</label>
            <input readonly type="text" class="form-control"
                id="id" name="id" value="{{ $categoria->id }}">
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <input type="text"
                class="form-control @error('descricao') is-invalid @enderror"
                id="descricao" name="descricao"
                value="{{ old('descricao', $categoria->descricao) }}">

            @error('descricao')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="margem_lucro" class="form-label">
                Margem de lucro (%)
            </label>
            <input type="number"
                class="form-control @error('margem_lucro') is-invalid @enderror"
                id="margem_lucro" name="margem_lucro"
                min="0" step="0.01"
                value="{{ old('margem_lucro', $categoria->margem_lucro ?? 0) }}">

            @error('margem_lucro')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
    </form>
@endsection