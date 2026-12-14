@extends('template')

@section('conteudo')
    <h1>Cadastro de Compra</h1>
    <p>Salve os dados abaixo, adicione os produtos e finalize a compra.</p>
    <form action="{{ url('compra/salvar') }}" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $compra->id }}">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="documento">Documento</label>
                <input class="form-control" id="documento" name="documento" value="{{ old('documento', $compra->documento) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="data">Data</label>
                <input type="date" class="form-control" id="data" name="data" value="{{ old('data', $compra->data->format('Y-m-d')) }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="fornecedor_id">Fornecedor</label>
                <select class="form-select" id="fornecedor_id" name="fornecedor_id">
                    <option value="">Selecione</option>
                    @foreach ($fornecedors as $fornecedor)
                        <option value="{{ $fornecedor->id }}" {{ $fornecedor->id == old('fornecedor_id', $compra->fornecedor_id) ? 'selected' : '' }}>{{ $fornecedor->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="forma_pagamento_id">Forma de pagamento</label>
                <select class="form-select" id="forma_pagamento_id" name="forma_pagamento_id">
                    <option value="">Selecione</option>
                    @foreach ($formas_pagamento as $forma)
                        <option value="{{ $forma->id }}" {{ $forma->id == old('forma_pagamento_id', $compra->forma_pagamento_id) ? 'selected' : '' }}>{{ $forma->descricao }} ({{ $forma->numero_parcelas }} parcela(s))</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Salvar e adicionar produtos</button>
        <a class="btn btn-secondary" href="{{ url('compra/listar') }}">Voltar</a>
    </form>
@endsection
