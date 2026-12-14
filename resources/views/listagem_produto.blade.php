@extends('template')

@section('conteudo')
    <h1>Listagem de Produto</h1>

    <a class="btn btn-sm btn-primary" href="{{ url('produto/novo') }}">
        Novo Produto
    </a>

    <table class="table table-bordered table-striped table-hover table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descri�ao</th>
                <th>Categoria</th>
                <th>Valor de compra</th>
                <th>Valor de venda</th>
                <th>Estoque</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produtos as $produto)
                <tr>
                    <td>{{ $produto->id }}</td>
                    <td>{{ $produto->descricao }}</td>
                    <td>{{ $produto->categoria->descricao }}</td>
                    <td>R$ {{ $produto->valor_compra }}</td>
                    <td>R$ {{ $produto->valor_venda }}</td>
                    <td>{{ $produto->quantidade_estoque }}</td>
                    <td>
                        <a class="btn btn-sm btn-primary"
                            href='{{ url("produto/editar/$produto->id") }}'>
                            <i class="bi bi-sm bi-pencil-square"></i>
                        </a>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-danger"
                            href='{{ url("produto/excluir/$produto->id") }}'>
                            <i class="bi bi-sm bi-trash3-fill"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $produtos->links() }}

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