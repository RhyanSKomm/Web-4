@extends('template')

@section('conteudo')
    <h1>Cadastro de Produto</h1>

<form action='{{ url("produto/salvar") }}' method="POST">
        @csrf

        <div class="row">
            <div class="col mb-3">
                <label for="id" class="form-label">ID</label>
                <input readonly type="text" class="form-control"
                    id="id" name="id" value="{{ $produto->id }}">
            </div>

            <div class="col mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <input type="text" class="form-control"
                    id="descricao" name="descricao"
                    value="{{ old('descricao', $produto->descricao) }}">
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label for="valor_compra" class="form-label">
                    Valor de compra (R$)
                </label>
                <input type="number" class="form-control"
                    id="valor_compra" name="valor_compra"
                    min="0" step="0.01"
                    value="{{ old('valor_compra', $produto->valor_compra) }}">
            </div>

            <div class="col mb-3">
                <label for="valor_venda" class="form-label">
                    Valor de venda (R$)
                </label>
                <input readonly type="number" class="form-control"
                    id="valor_venda" name="valor_venda"
                    step="0.01" value="{{ $produto->valor_venda }}">

                <div class="form-text">
                    Calculado ao salvar com a margem da categoria.
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col mb-3">
                <label for="categoria_id" class="form-label">Categoria</label>

                <select class="form-select"
                    id="categoria_id" name="categoria_id">
                    <option value="0">Selecione uma categoria</option>

                    @foreach ($categorias as $categoria)
                        <option
                            value="{{ $categoria->id }}"
                            {{ $categoria->id == old('categoria_id', $produto->categoria_id) ? 'selected' : '' }}>
                            {{ $categoria->descricao }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col mb-3">
                <label for="quantidade_estoque" class="form-label">
                    Quantidade em estoque
                </label>
                <input type="number" class="form-control"
                    id="quantidade_estoque" name="quantidade_estoque"
                    min="0" step="1"
                    value="{{ old('quantidade_estoque', $produto->quantidade_estoque) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
    </form>
@endsection