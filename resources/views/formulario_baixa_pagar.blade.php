@extends('template')

@section('conteudo')
    <h1>Registrar pagamento</h1>
    <p><strong>Documento:</strong> {{ $conta->documento }} | <strong>Fornecedor:</strong> {{ $conta->fornecedor->nome }}</p>
    <p><strong>Valor:</strong> R$ {{ number_format($conta->valor, 2, ',', '.') }} | <strong>Vencimento:</strong> {{ $conta->data_vencimento->format('d/m/Y') }}</p>
    @if ($conta->data_pagamento)
        <div class="alert alert-info">Essa conta j� foi paga em {{ $conta->data_pagamento->format('d/m/Y') }}.</div>
    @else
        <form method="POST" action="{{ url('conta_pagar/baixar') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $conta->id }}">
            <div class="mb-3">
                <label class="form-label" for="data_pagamento">Data do pagamento</label>
                <input class="form-control" type="date" name="data_pagamento" id="data_pagamento" value="{{ old('data_pagamento', date('Y-m-d')) }}">
            </div>
            <button class="btn btn-success" type="submit">Confirmar pagamento</button>
        </form>
    @endif
    <a class="btn btn-secondary mt-3" href="{{ url('conta_pagar/listar') }}">Voltar</a>
@endsection
