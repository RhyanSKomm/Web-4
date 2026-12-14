<table class="table table-bordered table-striped">
    <thead><tr><th>Documento</th><th>Cliente</th><th>Data da venda</th><th>Vencimento</th><th>Valor</th><th>Pagamento</th><th>Situação</th></tr></thead>
    <tbody>
        @forelse ($contas as $conta)
            <tr>
                <td>{{ $conta->documento }}</td><td>{{ $conta->cliente->nome }}</td>
                <td>{{ $conta->venda->data->format('d/m/Y') }}</td>
                <td>{{ $conta->data_vencimento->format('d/m/Y') }}</td>
                <td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td>
                <td>{{ $conta->data_pagamento ? $conta->data_pagamento->format('d/m/Y') : '—' }}</td>
                <td>{{ $conta->data_pagamento ? 'Paga' : ($conta->data_vencimento->toDateString() < date('Y-m-d') ? 'Vencida' : 'A vencer') }}</td>
            </tr>
        @empty
            <tr><td colspan="7">Nenhuma conta no período informado.</td></tr>
        @endforelse
    </tbody>
</table>
