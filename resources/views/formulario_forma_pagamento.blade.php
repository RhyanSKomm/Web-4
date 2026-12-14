@extends('template')

@section('conteudo')
    <h1>Cadastro de Forma de Pagamento</h1>

<form action='{{ url("forma_pagamento/salvar") }}' method="POST">
        @csrf

        <div class="row">
            <div class="col mb-3">
                <label for="id" class="form-label">ID</label>
                <input readonly type="text" class="form-control"
                    id="id" name="id" value="{{ $forma_pagamento->id }}">
            </div>

            <div class="col mb-3">
                <label for="descricao" class="form-label">Descri�ao</label>
                <input type="text" class="form-control"
                    id="descricao" name="descricao"
                    value="{{ old('descricao', $forma_pagamento->descricao) }}">
            </div>

            <div class="col mb-3">
                <label for="numero_parcelas" class="form-label">N�mero de parcelas</label>
                <input type="number" class="form-control"
                    id="numero_parcelas" name="numero_parcelas"
                    min="1" step="1"
                    value="{{ old('numero_parcelas', $forma_pagamento->numero_parcelas) }}">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a class="btn btn-secondary" href="{{ url('forma_pagamento/listar') }}">Voltar</a>
    </form>
@endsection
