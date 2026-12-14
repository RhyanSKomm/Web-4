@extends('template')

@section('conteudo')
<div class='d-flex align-items-center justify-content-between'>
    <h1>Cadastro de Atendimento</h1>
</div>

<form action='{{ url("atendimento/salvar") }}' method='POST' >
        <div class='row'>
            <div class="col mb-3">
                <label for="id" class="form-label">ID</label>
                <input readonly type="text" class="form-control" id="id" name="id" value='{{$atendimento->id}}'>
            </div>
            <div class="col mb-3">
            <label for="data" class="form-label">Data</label>
                <input type="date" class="form-control" id="data" name="data" value='{{old("data", $atendimento->data->format('Y-m-d')) }}'>
            </div>
            <div class="col mb-3">
            <label for="documento" class="form-label">Documento</label>
                <input type="text" class="form-control" id="documento" name="documento" value='{{old("documento", $atendimento->documento)}}'>
            </div>

        </div>
        <div class='row'>
            <div class="col mb-3">
            <label for="valor" class="form-label">Valor</label>
                <input readonly type="text" class="form-control" id="valor" name="valor" value='{{old("valor", $atendimento->valor) }}'>
            </div>
            <div class="col mb-3">
            <label for="cliente_id" class="form-label">Cliente</label>
            <select class='form-select' name="cliente_id" id="cliente_id">
                @foreach($clientes as $cliente)
                    <option {{ $cliente->id == old("cliente_id", $atendimento->cliente_id) ? "selected": ""}} value="{{$cliente->id}}">{{$cliente->nome}}</option>
                @endforeach
            
            </select>
              </div>

        </div>    

        <button type="submit" class="btn btn-primary">Salvar</button>
      </form>
@endsection