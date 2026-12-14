<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatorio Clientes</title>
    <style>
        .caixa {
            border: 1px solid gray;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .page-break {
           page-break-after: always;
        }        
    </style>
</head>
<body>
<h1>Listagem de Cliente</h1>

    @foreach($clientes as $cliente)
        <div class='caixa'>
            <p>
                @if ($cliente->foto != "")
                    <img src='{{public_path("storage/fotos/$cliente->foto")}}' style="width:150px; height: 150px; object-fit: cover">
                @else
                    <div style='height: 150px'></div>
                @endif
            </p>
            <p>ID: <strong>{{$cliente->id}}</strong></p>
            <p>Nome: <strong>{{$cliente->nome}}</strong></p>
            <p>Endereço: <strong>{{$cliente->endereco}}</strong></p>
            <p>Telefone: <strong>{{$cliente->telefone}}</strong></p>
            <p>E-mail: <strong>{{$cliente->email}}</strong></p>
            <p>Categoria: <strong>{{$cliente->categoria->descricao}}</strong></p>
    </div>  

        @if ($loop->iteration % 2 == 0 && !$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach    
    
</body>
</html>

