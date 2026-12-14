<!doctype html>
<html lang="pt-BR">
<head><meta charset="utf-8"><title>Dados da venda</title></head>
<body>
    <h1>Dados da venda {{ $venda->documento }}</h1>
    <p>Ol�, {{ $venda->cliente->nome }}.</p>
    <p>Confira os dados da sua compra realizada em {{ $venda->data->format('d/m/Y') }}.</p>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead><tr><th>Produto</th><th>Quantidade</th><th>Valor unit�rio</th><th>Total</th></tr></thead>
        <tbody>
            @foreach ($venda->itens as $item)
                <tr><td>{{ $item->produto->descricao }}</td><td>{{ $item->quantidade }}</td><td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td><td>R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Total da venda: R$ {{ number_format($venda->valor, 2, ',', '.') }}</strong></p>
    <p>Forma de pagamento: {{ $venda->forma_pagamento->descricao }}</p>
    <h2>Parcelas</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead><tr><th>Documento</th><th>Vencimento</th><th>Valor</th></tr></thead>
        <tbody>
            @foreach ($venda->contas as $conta)
                <tr><td>{{ $conta->documento }}</td><td>{{ $conta->data_vencimento->format('d/m/Y') }}</td><td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
