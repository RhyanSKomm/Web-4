@extends('template')

@section('conteudo')
    <h1>Cadastro de Venda</h1>
    <p>Salve os dados abaixo, adicione os produtos e finalize a venda.</p>
    <form action="{{ url('venda/salvar') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $venda->id }}">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="documento">Documento</label>
                <input class="form-control" id="documento" name="documento" value="{{ old('documento', $venda->documento) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="data">Data</label>
                <input type="date" class="form-control" id="data" name="data" value="{{ old('data', $venda->data->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="cliente_id">Cliente</label>
                <select class="form-select" id="cliente_id" name="cliente_id">
                    <option value="">Selecione</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ $cliente->id == old('cliente_id', $venda->cliente_id) ? 'selected' : '' }}>{{ $cliente->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="forma_pagamento_id">Forma de pagamento</label>
                <select class="form-select" id="forma_pagamento_id" name="forma_pagamento_id">
                    <option value="">Selecione</option>
                    @foreach ($formas_pagamento as $forma)
                        <option value="{{ $forma->id }}" {{ $forma->id == old('forma_pagamento_id', $venda->forma_pagamento_id) ? 'selected' : '' }}>{{ $forma->descricao }} ({{ $forma->numero_parcelas }} parcela(s))</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Salvar e adicionar produtos</button>
        <a class="btn btn-secondary" href="{{ url('venda/listar') }}">Voltar</a>
    </form>
@endsection
