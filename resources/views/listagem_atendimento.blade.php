@extends('template')

@section('conteudo')
<h1>Listagem de Atendimentos</h1>
      <a class='btn btn-primary' href="{{ url('atendimento/novo') }}">Novo Atendimento</a>
      <table class='table table-bordered table-striped table-hover' >
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Data</th>
                <th>Valor</th>
                <th>Documento</th>
                <th>Servi�os</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($atendimentos as $atendimento)
                <tr>
                    <td>{{$atendimento->id}}</td>
                    <td>{{$atendimento->cliente->nome}}</td>
                    <td>{{$atendimento->data->format('d/m/Y')}}</td>
                    <td>{{$atendimento->valor}}</td>
                    <td>{{$atendimento->documento}}</td>
                    <td class='d-flex justify-content-between'>
                        <div>
                            <ul>
                            @foreach($atendimento->atendimento_servicos as $atendimento_servico)
                                <li>{{$atendimento_servico->servico->descricao}}</li>
                            @endforeach
                            </ul>
                        </div>
                        <a class='btn btn-primary align-self-start' href='{{url("atendimento/servicos/$atendimento->id") }}'><i class="bi bi-tools"></i></a>
                    </td>

                    <td>
                        <a class='btn btn-primary' href='{{url("atendimento/editar/$atendimento->id") }}'><i class="bi bi-pencil-square"></i></a>
                    </td>
                    <td>
                        <a class='btn btn-danger' href='{{url("atendimento/excluir/$atendimento->id")}}'><i class="bi bi-trash3-fill"></i></a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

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