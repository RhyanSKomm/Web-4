<?php

namespace App\Http\Controllers;

use App\Models\ContaReceber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ContaReceberController extends Controller
{
    function listar(Request $request)
    {
        $request->validate(['situacao' => ['nullable', 'in:aberta,paga']]);
        $consulta = ContaReceber::with('cliente', 'venda')->orderBy('data_vencimento')->orderBy('id');
        if ($request->situacao == 'aberta') {
            $consulta->whereNull('data_pagamento');
        }
        if ($request->situacao == 'paga') {
            $consulta->whereNotNull('data_pagamento');
        }
        $contas = $consulta->paginate(10)->withQueryString();
        return view('listagem_conta_receber', compact('contas'));
    }

    function baixa($id)
    {
        $conta = ContaReceber::with('cliente')->findOrFail($id);
        return view('formulario_baixa_receber', compact('conta'));
    }

    function baixar(Request $request)
    {
        $request->validate([
            'id' => ['required', 'exists:conta_receber,id'],
            'data_pagamento' => ['required', 'date'],
        ], [
            'data_pagamento.required' => 'Informe a data do pagamento.',
            'data_pagamento.date' => 'Informe uma data de pagamento v�lida.',
        ]);
        $alterada = DB::transaction(function () use ($request) {
            $conta = ContaReceber::findOrFail($request->id);
            if ($conta->data_pagamento) {
                return false;
            }
            $conta->data_pagamento = $request->data_pagamento;
            $conta->situacao = 'paga';
            $conta->save();
            return true;
        });
        return redirect('conta_receber/listar')->with($alterada ? 'sucesso' : 'aviso', $alterada ? 'Pagamento registrado.' : 'Essa conta j� estava paga.');
    }
    function dadosRelatorio(Request $request)
    {
        $request->merge([
            'data_inicio' => $request->input('data_inicio', date('Y-m-01')),
            'data_fim' => $request->input('data_fim', date('Y-m-t')),
        ]);
        $request->validate([
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
        ], [
            'data_inicio.required' => 'Informe a data inicial das vendas.',
            'data_inicio.date' => 'Data inicial inv�lida.',
            'data_fim.required' => 'Informe a data final das vendas.',
            'data_fim.date' => 'Data final inv�lida.',
            'data_fim.after_or_equal' => 'A data final deve ser igual ou posterior � inicial.',
        ]);
        $data_inicio = $request->data_inicio;
        $data_fim = $request->data_fim;
        $contas = ContaReceber::with('cliente', 'venda')
            ->whereHas('venda', function ($consulta) use ($data_inicio, $data_fim) {
                $consulta->whereDate('data', '>=', $data_inicio)->whereDate('data', '<=', $data_fim);
            })
            ->orderBy('data_vencimento')->orderBy('id')->get();
        $vencidos = 0;
        $a_vencer = 0;
        $pagos = 0;
        foreach ($contas as $conta) {
            if ($conta->data_pagamento) {
                $pagos += $conta->valor;
            } elseif ($conta->data_vencimento->toDateString() < date('Y-m-d')) {
                $vencidos += $conta->valor;
            } else {
                $a_vencer += $conta->valor;
            }
        }
        return compact('contas', 'data_inicio', 'data_fim', 'vencidos', 'a_vencer', 'pagos');
    }

    function relatorio(Request $request)
    {
        return view('relatorio_contas_receber', $this->dadosRelatorio($request));
    }

    function pdf(Request $request)
    {
        $pdf = Pdf::loadView('relatorio_contas_receber_pdf', $this->dadosRelatorio($request));
        return $pdf->download('contas_a_receber.pdf');
    }
}
