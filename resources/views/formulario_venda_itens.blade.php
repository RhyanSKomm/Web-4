@extends('template')

@section('conteudo')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Venda #{{ $venda->id }}</h1>
        <a class="btn btn-secondary" href="{{ url('venda/listar') }}">Voltar</a>
    </div>
    <div class="border rounded p-3 mb-3">
        <p><strong>Documento:</strong> {{ $venda->documento }} | <strong>Data:</strong> {{ $venda->data->format('d/m/Y') }}</p>
        <p><strong>Cliente:</strong> {{ $venda->cliente->nome }} | <strong>Pagamento:</strong> {{ $venda->forma_pagamento->descricao }}</p>
        <p class="mb-0"><strong>Total: R$ {{ number_format($venda->valor, 2, ',', '.') }}</strong> | Situa�ao: {{ ucfirst($venda->situacao) }}</p>
    </div>
    @if ($venda->situacao == 'rascunho')
        <h2 class="h4">{{ $item->id ? 'Editar produto' : 'Adicionar produto' }}</h2>
        <form class="border rounded p-3 mb-3" method="POST" action="{{ url('venda/item/salvar') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $item->id }}">
            <input type="hidden" name="venda_id" value="{{ $venda->id }}">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" for="produto_id">Produto</label>
                    <select class="form-select" id="produto_id" name="produto_id">
                        <option value="">Selecione</option>
                        @foreach ($produtos as $produto)
                            <option value="{{ $produto->id }}" {{ $produto->id == old('produto_id', $item->produto_id) ? 'selected' : '' }}>{{ $produto->descricao }} - estoque {{ $produto->quantidade_estoque }} (R$ {{ number_format($produto->valor_venda, 2, ",", ".") }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label" for="quantidade">Quantidade</label>
                    <input type="number" min="1" step="1" class="form-control" id="quantidade" name="quantidade" value="{{ old('quantidade', $item->quantidade) }}">
                </div>
                
            </div>
            <button class="btn btn-primary" type="submit">Salvar produto</button>
            @if ($item->id)
                <a class="btn btn-secondary" href="{{ url('venda/itens/'.$venda->id) }}">Cancelar edi�ao</a>
            @endif
        </form>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Produto</th><th>Quantidade</th><th>Valor unit�rio</th><th>Total</th><th>A�oes</th></tr></thead>
            <tbody>
                @forelse ($venda->itens as $linha)
                    <tr>
                        <td>{{ $linha->produto->descricao }}</td><td>{{ $linha->quantidade }}</td>
                        <td>R$ {{ number_format($linha->valor_unitario, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($linha->valor_total, 2, ',', '.') }}</td>
                        <td>
                            @if ($venda->situacao == 'rascunho')
                                <a class="btn btn-sm btn-primary" href="{{ url('venda/item/editar/'.$linha->id) }}">Editar</a>
                                <a class="btn btn-sm btn-danger" onclick="return confirm('Remover esse produto?')" href="{{ url('venda/item/excluir/'.$linha->id) }}">Excluir</a>
                            @else
                                Finalizada
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Adicione os produtos da venda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($venda->situacao == 'rascunho')
        <p>O estoque e as contas a receber serao atualizados ao finalizar.</p>
        <form method="POST" action="{{ url('venda/finalizar/'.$venda->id) }}" onsubmit="return confirm('Finalizar a venda? Os produtos e valores serao confirmados.')">
            @csrf
            <button class="btn btn-success" type="submit">Finalizar venda</button>
            <a class="btn btn-secondary" href="{{ url('venda/editar/'.$venda->id) }}">Editar dados principais</a>
        </form>
    @else
        <h2 class="h4">Contas a receber geradas</h2>
        <table class="table table-bordered">
            <thead><tr><th>Documento</th><th>Vencimento</th><th>Valor</th><th>Situa�ao</th></tr></thead>
            <tbody>
                @foreach ($venda->contas as $conta)
                    <tr><td>{{ $conta->documento }}</td><td>{{ $conta->data_vencimento->format('d/m/Y') }}</td><td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td><td>{{ $conta->data_pagamento ? 'Paga' : 'Aberta' }}</td></tr>
                @endforeach
            </tbody>
        </table>
        <form method="POST" action="{{ url('venda/email/'.$venda->id) }}">@csrf<button class="btn btn-primary" type="submit">Reenviar e-mail da venda</button></form>
    @endif
@endsection
