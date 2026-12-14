<?php

namespace App\Http\Controllers;

use App\Models\Atendimento;
use App\Models\Atendimento_servico;
use App\Models\Cliente;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtendimentoController extends Controller
{
    function listar() {
        $atendimentos = 
            Atendimento::
                orderBy('data')->
                orderBy('id')->
                with('cliente')->
                get();
        return view('listagem_atendimento', compact('atendimentos'));
    }

    function novo() {
        $atendimento = new Atendimento();
        $atendimento->id = 0;
        $atendimento->data = date('Y-m-d');
        $atendimento->cliente_id = 0;
        $atendimento->valor = 0;
        $atendimento->documento = '';

        $clientes = Cliente::orderBy('nome')->get();

        return view('formulario_atendimento', compact('atendimento', 'clientes'));
    }


    function salvar(Request $request) {
        if ($request->id == 0) {
          $atendimento = new Atendimento();
          $atendimento->valor = 0;
        }  else {
          $atendimento = Atendimento::find($request->id);
        }
        $atendimento->documento = $request->documento;
        $atendimento->data = $request->data;
        $atendimento->cliente_id = $request->cliente_id;


        $atendimento->save();
        if ($request->id == 0) {
            return redirect('atendimento/servicos/'.$atendimento->id);
        } else {
            return redirect('atendimento/listar');
        }
     }

     function editar($id) {
        $atendimento = Atendimento::find($id);

        $clientes = Cliente::orderBy('nome')->get();

        return view('formulario_atendimento', compact('atendimento', 'clientes'));
        
    }

    function excluir($id) {
        $atendimento = Atendimento::find($id);
          
        $atendimento->delete();
        return redirect('atendimento/listar');
    }

    function servicos($id) {
        $atendimento = Atendimento::find($id);
        $servicos = Servico::orderBy('descricao')->get();

        $atendimento_servico = new Atendimento_servico();
        $atendimento_servico->atendimento_id = $atendimento->id;
        $atendimento_servico->servico_id = 0;
        $atendimento_servico->valor = 0;
        $atendimento_servico->observacao = "";
        $atendimento_servico->id = 0;
        return view('formulario_atendimentoservico', compact('atendimento', 'servicos', 'atendimento_servico'));    
    }

    function salvarServico(Request $request) {
        $valor_anterior = 0;
        if ($request->id == 0) {
            $atendimento_servico = new Atendimento_servico();
        } else {
            $atendimento_servico = Atendimento_servico::find($request->id);
            $valor_anterior = $atendimento_servico->valor;

        }
        
        $atendimento_servico->atendimento_id = $request->atendimento_id;
        $atendimento_servico->servico_id = $request->servico_id;
        $atendimento_servico->observacao = $request->observacao;
        
        $servico = Servico::find($atendimento_servico->servico_id);
        
        $atendimento_servico->valor = $servico->valor;
        $atendimento_servico->save();

        $atendimento = Atendimento::find($request->atendimento_id);
        
        $atendimento->valor = DB::
            table('atendimento_servico')
            ->where('atendimento_id', '=', $atendimento->id)
            ->sum('valor');
       
       //     $atendimento->valor + $atendimento_servico->valor - $valor_anterior;

        $atendimento->save();
    
        return redirect('atendimento/servicos/'.$atendimento_servico->atendimento_id);
    }

    function excluirServico($id) {
        $atendimento_servico = Atendimento_servico::find($id);      
        $atendimento = Atendimento::find($atendimento_servico->atendimento_id);
        $atendimento_servico->delete();

//        $atendimento->valor = $atendimento->valor - $atendimento_servico->valor;
  //      if ($atendimento->valor < 0) {
            //$atendimento->valor = 0;
        ////}

        $atendimento->valor = DB::
        table('atendimento_servico')
        ->where('atendimento_id', '=', $atendimento->id)
        ->sum('valor');
     
        $atendimento->save();
        return redirect('atendimento/servicos/'.$atendimento->id);

    }

    function editarServico($id) {
        $atendimento_servico = Atendimento_servico::find($id);

        $atendimento = Atendimento::find($atendimento_servico->atendimento_id);

        $servicos = Servico::orderBy('descricao')->get();

        return view('formulario_atendimentoservico', compact('atendimento', 'servicos', 'atendimento_servico'));    

    }

    
}
