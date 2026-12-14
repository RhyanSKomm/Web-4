@extends('template')

@section('conteudo')
    <h1>Listagem de Categoria</h1>

    <a class="btn btn-sm btn-primary" href="{{ url('categoria/novo') }}">
        Nova Categoria
    </a>

    <table class="table table-bordered table-striped table-hover table-sm">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descri�ao</th>
                <th>Margem de lucro</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>{{ $categoria->descricao }}</td>
                    <td>{{ $categoria->margem_lucro }}%</td>
                    <td>
                        <a class="btn btn-sm btn-primary"
                            href='{{ url("categoria/editar/$categoria->id") }}'>
                            <i class="bi bi-sm bi-pencil-square"></i>
                        </a>
                    </td>
                    <td>
                        <a class="btn btn-sm btn-danger"
                            href='{{ url("categoria/excluir/$categoria->id") }}'>
                            <i class="bi bi-sm bi-trash3-fill"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $categorias->links() }}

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