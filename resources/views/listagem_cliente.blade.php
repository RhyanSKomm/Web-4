@extends('template')

@section('conteudo')
    <h1>Clientes</h1>
    <a class="btn btn-primary mb-3" href="{{ url('cliente/novo') }}">Novo Cliente</a>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm">
            <thead><tr><th>ID</th><th>Nome</th><th>Documento</th><th>E-mail</th><th>Endere�o</th><th>Telefone</th><th>A�oes</th></tr></thead>
            <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente->id }}</td><td>{{ $cliente->nome }}</td><td>{{ $cliente->documento }}</td><td>{{ $cliente->email }}</td><td>{{ $cliente->endereco }}</td><td>{{ $cliente->telefone }}</td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="{{ url('cliente/editar/'.$cliente->id) }}">Editar</a>
                            <a class="btn btn-sm btn-danger" onclick="return confirm('Excluir esse cliente?')" href="{{ url('cliente/excluir/'.$cliente->id) }}">Excluir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Nenhum cliente cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $clientes->links() }}
@endsection
