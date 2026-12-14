<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Mail\MensagemCliente;
use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Venda;
use App\Models\Atendimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class ClienteController extends Controller
{
    function listar()
    {
        $clientes = Cliente::with('categoria')->orderBy('nome')->paginate(10);
        return view('listagem_cliente', compact('clientes'));
    }

    function novo()
    {
        $cliente = new Cliente();
        $cliente->id = 0;
        $cliente->nome = '';
        $cliente->documento = '';
        $cliente->email = '';
        $cliente->endereco = '';
        $cliente->telefone = '';
        $cliente->categoria_id = 0;
        $cliente->foto = '';
        $categorias = Categoria::orderBy('descricao')->get();
        return view('formulario_cliente', compact('cliente', 'categorias'));
    }

    function salvar(ClienteRequest $request)
    {
        $cliente = $request->id == 0 ? new Cliente() : Cliente::findOrFail($request->id);
        $foto_anterior = $cliente->foto ?? '';
        $cliente->nome = $request->nome;
        $cliente->documento = $request->documento;
        $cliente->email = $request->email;
        $cliente->endereco = $request->endereco;
        $cliente->telefone = $request->telefone;
        $cliente->categoria_id = $request->categoria_id;
        $cliente->foto = $foto_anterior;
        if ($request->hasFile('arquivo')) {
            $cliente->foto = basename($request->file('arquivo')->store('fotos', 'public'));
        }
        $cliente->save();
        if ($request->hasFile('arquivo') && $foto_anterior != '') {
            Storage::disk('public')->delete('fotos/'.$foto_anterior);
        }
        return redirect('cliente/listar')->with('sucesso', 'Cliente salvo.');
    }

    function editar($id)
    {
        $cliente = Cliente::findOrFail($id);
        $categorias = Categoria::orderBy('descricao')->get();
        return view('formulario_cliente', compact('cliente', 'categorias'));
    }

    function excluir($id)
    {
        $cliente = Cliente::findOrFail($id);
        if (Venda::where('cliente_id', $id)->exists() || Atendimento::where('cliente_id', $id)->exists()) {
            return back()->with('erro', 'Esse cliente está vinculado a uma operação e não pode ser excluído.');
        }
        $foto = $cliente->foto;
        $cliente->delete();
        if ($foto != '') {
            Storage::disk('public')->delete('fotos/'.$foto);
        }
        return redirect('cliente/listar')->with('sucesso', 'Cliente excluído.');
    }

    function foto($id)
    {
        $cliente = Cliente::findOrFail($id);
        abort_if(!$cliente->foto, 404);
        $caminho = 'fotos/'.basename($cliente->foto);
        if (Storage::disk('public')->exists($caminho)) {
            return Storage::disk('public')->response($caminho);
        }
        abort_unless(Storage::disk('local')->exists($caminho), 404);
        return Storage::disk('local')->response($caminho);
    }

    function relatorio()
    {
        $clientes = Cliente::with('categoria')->orderBy('nome')->get();
        return Pdf::loadView('relatorio_clientes', compact('clientes'))->download('clientes.pdf');
    }

    function email($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('formulario_email', compact('cliente'));
    }

    function enviaremail(Request $request)
    {
        $request->validate(['id' => ['required', 'exists:cliente,id'], 'mensagem' => ['required', 'string', 'max:5000']]);
        $cliente = Cliente::findOrFail($request->id);
        Mail::to($cliente->email)->send(new MensagemCliente($cliente, $request->mensagem));
        return redirect('cliente/listar')->with('sucesso', 'Mensagem encaminhada.');
    }
}
