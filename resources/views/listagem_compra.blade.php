@extends('template')

@section('conteudo')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1>Compras</h1>
        <a class="btn btn-primary" href="{{ url('compra/novo') }}">Nova compra</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover table-sm">
            <thead>
                <tr><th>ID</th><th>Documento</th><th>Data</th><th>Fornecedor</th><th>Valor</th><th>Situa�ao</th><th>A�oes</th></tr>
            </thead>
            <tbody>
                @forelse ($compras as $compra)
                    <tr>
                        <td>{{ $compra->id }}</td>
                        <td>{{ $compra->documento }}</td>
                        <td>{{ $compra->data->format('d/m/Y') }}</td>
                        <td>{{ $compra->fornecedor->nome }}</td>
                        <td>R$ {{ number_format($compra->valor, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($compra->situacao) }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="{{ url('compra/itens/'.$compra->id) }}">Detalhes e produtos</a>
                            @if ($compra->situacao == 'rascunho')
                                <a class="btn btn-sm btn-secondary" href="{{ url('compra/editar/'.$compra->id) }}">Editar dados</a>
                                <a class="btn btn-sm btn-danger" onclick="return confirm('Excluir esse rascunho?')" href="{{ url('compra/excluir/'.$compra->id) }}">Excluir</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Nenhuma compra cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $compras->links() }}
@endsection
