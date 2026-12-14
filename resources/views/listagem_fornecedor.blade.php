@extends('template')

@section('conteudo')
    <h1>Listagem de Fornecedor</h1>

    <a class="btn btn-sm btn-primary" href="{{ url('fornecedor/novo') }}">
        Novo Fornecedor
    </a>

    <table class="table table-bordered table-striped table-hover table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Documento</th>
                <th>E-mail</th>
                <th>Endere�o</th>
                <th>Telefone</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($fornecedores as $fornecedor)
                <tr>
                    <td>{{ $fornecedor->id }}</td>
                    <td>{{ $fornecedor->nome }}</td>
                    <td>{{ $fornecedor->documento }}</td>
                    <td>{{ $fornecedor->email }}</td>
                    <td>{{ $fornecedor->endereco }}</td>
                    <td>{{ $fornecedor->telefone }}</td>
                    <td>
                        <a class="btn btn-sm btn-primary"
                            href='{{ url("fornecedor/editar/$fornecedor->id") }}'>
                            <i class="bi bi-sm bi-pencil-square"></i>
                        </a>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-danger"
                            href='{{ url("fornecedor/excluir/$fornecedor->id") }}'>
                            <i class="bi bi-sm bi-trash3-fill"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $fornecedores->links() }}

    <script>
        let botoes = document.querySelectorAll('.btn-danger');

        botoes.forEach(botao => botao.addEventListener('click', function(event) {
            let confirma = confirm('Deseja excluir este registro?');

            if (!confirma) {
                event.preventDefault();
            }
        }));
    </script>
@endsection
