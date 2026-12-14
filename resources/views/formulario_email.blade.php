@extends('template')

@section ('conteudo')
<h1>Enviar E-mail</h1>
<form action="{{url('cliente/enviaremail') }}" method='POST'>
    <input type="hidden" name='id' value='{{$cliente->id}}'>
    <div class="col mb-3">
        <label for="Cliente" class="form-label">Cliente</label>
        <p>{{$cliente->nome}} - {{$cliente->email}}</p>
    </div>
    <div class="col mb-3">
        <label for="mensagem" class="form-label">Mensagem</label>
        <textarea rows='5' name="mensagem" id="mensagem" class='form-control'></textarea>
    </div>
    <p><button class='btn btn-primary' type='submit'>Enviar</button></p>
</form>

@endsection