@extends('template')

@section('conteudo')
    <h1>Formas de Pagamento</h1>
    <a class="btn btn-primary mb-3" href="{{ url('forma_pagamento/novo') }}">Nova Forma de Pagamento</a>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead><tr><th>ID</th><th>Descri�ao</th><th>Parcelas</th><th>Configura�ao</th><th>A�oes</th></tr></thead>
            <tbody>
                @forelse ($formas_pagamento as $forma_pagamento)
                    <tr>
                        <td>{{ $forma_pagamento->id }}</td><td>{{ $forma_pagamento->descricao }}</td><td>{{ $forma_pagamento->numero_parcelas }}</td>
                        <td>{{ $forma_pagamento->itens->count() == $forma_pagamento->numero_parcelas && round($forma_pagamento->itens->sum('porcentagem'), 2) == 100 ? 'Pronta para uso' : 'Configurar parcelas' }}</td>
                        <td>
                            <a class="btn btn-sm btn-success" href="{{ url('forma_pagamento/parcelas/'.$forma_pagamento->id) }}">Parcelas</a>
                            <a class="btn btn-sm btn-primary" href="{{ url('forma_pagamento/editar/'.$forma_pagamento->id) }}">Editar</a>
                            <a class="btn btn-sm btn-danger" onclick="return confirm('Excluir essa forma de pagamento?')" href="{{ url('forma_pagamento/excluir/'.$forma_pagamento->id) }}">Excluir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Nenhuma forma de pagamento cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $formas_pagamento->links() }}
@endsection
