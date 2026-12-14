@extends('template')

@section('conteudo')
    <h1>Contas a pagar</h1>
    <form class="row mb-3" method="GET" action="{{ url('conta_pagar/listar') }}">
        <div class="col-md-4">
            <label for="situacao" class="form-label">Situa�ao</label>
            <select class="form-select" name="situacao" id="situacao">
                <option value="">Todas</option>
                <option value="aberta" {{ request('situacao') == 'aberta' ? 'selected' : '' }}>Abertas</option>
                <option value="paga" {{ request('situacao') == 'paga' ? 'selected' : '' }}>Pagas</option>
            </select>
        </div>
        <div class="col-md-4 align-self-end"><button class="btn btn-primary" type="submit">Filtrar</button></div>
    </form>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>Documento</th><th>Fornecedor</th><th>Compra</th><th>Vencimento</th><th>Valor</th><th>Pagamento</th><th>Situa�ao</th><th>A�ao</th></tr></thead>
            <tbody>
                @forelse ($contas as $conta)
                    <tr>
                        <td>{{ $conta->documento }}</td>
                        <td>{{ $conta->fornecedor->nome }}</td>
                        <td><a href="{{ url('compra/itens/'.$conta->compra_id) }}">#{{ $conta->compra_id }}</a></td>
                        <td>{{ $conta->data_vencimento->format('d/m/Y') }}</td>
                        <td>R$ {{ number_format($conta->valor, 2, ',', '.') }}</td>
                        <td>{{ $conta->data_pagamento ? $conta->data_pagamento->format('d/m/Y') : '-' }}</td>
                        <td>{{ $conta->data_pagamento ? 'Paga' : ($conta->data_vencimento->toDateString() < date('Y-m-d') ? 'Vencida' : 'A vencer') }}</td>
                        <td>
                            @if (!$conta->data_pagamento)
                                <a class="btn btn-sm btn-success" href="{{ url('conta_pagar/baixa/'.$conta->id) }}">Registrar pagamento</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">Nenhuma conta encontrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $contas->links() }}
@endsection
