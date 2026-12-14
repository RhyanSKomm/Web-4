@extends('template')

@section('conteudo')
    <h1>Parcelas - {{ $forma_pagamento->descricao }}</h1>
    <p>Informe a porcentagem e o prazo de cada parcela. O prazo � contado em dias ap�s a data da compra ou venda; zero significa pagamento no mesmo dia.</p>
    @php
        $total_porcentagem = round($forma_pagamento->itens->sum('porcentagem'), 2);
        $configurada = $forma_pagamento->itens->count() == $forma_pagamento->numero_parcelas && $total_porcentagem == 100;
    @endphp
    <div class="alert {{ $configurada ? 'alert-success' : 'alert-warning' }}">
        {{ $forma_pagamento->itens->count() }} de {{ $forma_pagamento->numero_parcelas }} parcela(s) cadastrada(s).
        Total: {{ number_format($total_porcentagem, 2, ',', '.') }}%.
        {{ $configurada ? 'Forma de pagamento pronta para uso.' : 'Complete o n�mero de parcelas e a soma de 100% para usar nas opera�oes.' }}
    </div>
    <form class="border rounded p-3 mb-3" method="POST" action="{{ url('forma_pagamento/parcela/salvar') }}">
        @csrf
        <input type="hidden" name="id" value="{{ $item->id }}">
        <input type="hidden" name="forma_pagamento_id" value="{{ $forma_pagamento->id }}">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="porcentagem">Porcentagem (%)</label>
                <input class="form-control" type="number" step="0.01" min="0.01" max="100" name="porcentagem" id="porcentagem" value="{{ old('porcentagem', $item->porcentagem) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="dia">Prazo em dias</label>
                <input class="form-control" type="number" step="1" min="0" name="dia" id="dia" value="{{ old('dia', $item->dia) }}">
            </div>
        </div>
        <button class="btn btn-primary" type="submit">{{ $item->id ? 'Salvar altera�ao' : 'Adicionar parcela' }}</button>
        @if ($item->id)
            <a class="btn btn-secondary" href="{{ url('forma_pagamento/parcelas/'.$forma_pagamento->id) }}">Cancelar edi�ao</a>
        @endif
    </form>
    <table class="table table-bordered table-striped">
        <thead><tr><th>Porcentagem</th><th>Prazo em dias</th><th>A�oes</th></tr></thead>
        <tbody>
            @foreach ($forma_pagamento->itens->sortBy('dia') as $parcela)
                <tr>
                    <td>{{ number_format($parcela->porcentagem, 2, ',', '.') }}%</td><td>{{ $parcela->dia }}</td>
                    <td>
                        <a class="btn btn-sm btn-primary" href="{{ url('forma_pagamento/parcela/editar/'.$parcela->id) }}">Editar</a>
                        <a class="btn btn-sm btn-danger" onclick="return confirm('Excluir essa parcela?')" href="{{ url('forma_pagamento/parcela/excluir/'.$parcela->id) }}">Excluir</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <a class="btn btn-secondary" href="{{ url('forma_pagamento/listar') }}">Voltar</a>
    <a class="btn btn-outline-primary" href="{{ url('forma_pagamento/editar/'.$forma_pagamento->id) }}">Editar forma de pagamento</a>
@endsection
