@extends('template')

@section('conteudo')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1>Vendas</h1>
        <a class="btn btn-primary" href="{{ url('venda/novo') }}">Nova venda</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-sm">
            <thead>
                <tr><th>ID</th><th>Documento</th><th>Data</th><th>Cliente</th><th>Valor</th><th>Situação</th><th>Ações</th></tr>
            </thead>
            <tbody>
                @forelse ($vendas as $venda)
                    <tr>
                        <td>{{ $venda->id }}</td>
                        <td>{{ $venda->documento }}</td>
                        <td>{{ $venda->data->format('d/m/Y') }}</td>
                        <td>{{ $venda->cliente->nome }}</td>
                        <td>R$ {{ number_format($venda->valor, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($venda->situacao) }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="{{ url('venda/itens/'.$venda->id) }}">Detalhes e produtos</a>
                            @if ($venda->situacao == 'rascunho')
                                <a class="btn btn-sm btn-secondary" href="{{ url('venda/editar/'.$venda->id) }}">Editar dados</a>
                                <a class="btn btn-sm btn-danger" onclick="return confirm('Excluir esse rascunho?')" href="{{ url('venda/excluir/'.$venda->id) }}">Excluir</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Nenhuma venda cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $vendas->links() }}
@endsection
