@extends('template')

@section('conteudo')
<div class='d-flex align-items-center justify-content-between'>
    <h1>Cadastro de Atendimento</h1>
    <a class='btn btn-primary' href="{{url('atendimento/listar')}}">Voltar</a>
</div>

<div class='border border-warning p-3 mb-3'>
        <div class='row'>
            <div class="col mb-3">
                <label for="id" class="form-label">ID</label>
                <p>{{$atendimento->id}}</p>
            </div>
            <div class="col mb-3">
                <label for="data" class="form-label">Data</label>
                <p>{{$atendimento->data->format('d/m/Y')}}</p>
            </div>
            <div class="col mb-3">
            <label for="documento" class="form-label">Documento</label>
            <p>{{$atendimento->documento}}</p>
            </div>

            <div class="col mb-3">
                <label for="valor" class="form-label">Valor</label>
                <p>{{$atendimento->valor}}</p>
            </div>
            <div class="col mb-3">
                <label for="cliente_id" class="form-label">Cliente</label>
                <p>{{$atendimento->cliente->nome}}</p>
            </div>

        </div>    

        </div>



      <form class='border border-primary p-3 border-5' action='{{ url("atendimento/servicos/salvar") }}' method='POST' >
        <div class='row'>
                <input type="hidden" id="atendimento_id" name="atendimento_id" value='{{$atendimento->id}}'>

                <input type="hidden" id="id" name="id" value='{{$atendimento_servico->id}}'>

            <div class="col mb-3">
                <label for="servico_id" class="form-label">Servi�o</label>
                <select class='form-select' name="servico_id" id="servico_id">
                    @foreach($servicos as $servico)
                        <option {{$servico->id==$atendimento_servico->servico_id ? 'selected': ''}} value="{{$servico->id}}">{{$servico->descricao}} - R$ {{$servico->valor}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col mb-3">
                <label for="id" class="form-label">Observa�ao</label>
                <input type="text" class="form-control" id="observacao" name="observacao" value="{{$atendimento_servico->observacao}}"
                >
            </div>
        </div>    

        <button type="submit" class="btn btn-primary">Salvar</button>
      </form>
      <div class='border border-success p-3 mt-3'>
      <h2>Servi�os</h2>  
      <table class='table table-bordered table-striped table-hover' >
        <thead>
            <tr>
                <th>Servi�o</th>
                <th>Valor</th>
                <th>Observa�ao</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($atendimento->atendimento_servicos as $atendimento_servico)
                <tr>
                    <td>{{$atendimento_servico->servico->descricao}}</td>
                    <td>{{$atendimento_servico->valor}}</td>
                    <td>{{$atendimento_servico->observacao}}</td>
                    <td>
                        <a class='btn btn-primary' href='{{url("atendimento/servico/editar/$atendimento_servico->id")}}'><i class="bi bi-pen-fill"></i></a>
                    </td>
                    
                    <td>
                        <a class='btn btn-danger' href='{{url("atendimento/servico/excluir/$atendimento_servico->id")}}'><i class="bi bi-trash3-fill"></i></a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

      </div>  



@endsection