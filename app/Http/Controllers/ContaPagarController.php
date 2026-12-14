<?php

namespace App\Http\Controllers;

use App\Models\ContaPagar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ContaPagarController extends Controller
{
    function listar(Request $request)
    {
        $request->validate(['situacao' => ['nullable', 'in:aberta,paga']]);
        $consulta = ContaPagar::with('fornecedor', 'compra')->orderBy('data_vencimento')->orderBy('id');
        if ($request->situacao == 'aberta') {
            $consulta->whereNull('data_pagamento');
        }
        if ($request->situacao == 'paga') {
            $consulta->whereNotNull('data_pagamento');
        }
        $contas = $consulta->paginate(10)->withQueryString();
        return view('listagem_conta_pagar', compact('contas'));
    }

    function baixa($id)
    {
        $conta = ContaPagar::with('fornecedor')->findOrFail($id);
        return view('formulario_baixa_pagar', compact('conta'));
    }

    function baixar(Request $request)
    {
        $request->validate([
            'id' => ['required', 'exists:conta_pagar,id'],
            'data_pagamento' => ['required', 'date'],
        ], [
            'data_pagamento.required' => 'Informe a data do pagamento.',
            'data_pagamento.date' => 'Informe uma data de pagamento válida.',
        ]);
        $alterada = DB::transaction(function () use ($request) {
            $conta = ContaPagar::findOrFail($request->id);
            if ($conta->data_pagamento) {
                return false;
            }
            $conta->data_pagamento = $request->data_pagamento;
            $conta->situacao = 'paga';
            $conta->save();
            return true;
        });
        return redirect('conta_pagar/listar')->with($alterada ? 'sucesso' : 'aviso', $alterada ? 'Pagamento registrado.' : 'Essa conta já estava paga.');
    }
    
}
