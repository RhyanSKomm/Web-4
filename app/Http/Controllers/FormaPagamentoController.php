<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormaPagamentoRequest;
use App\Http\Requests\FormaPagamentoItemRequest;
use App\Models\FormaPagamento;
use App\Models\FormaPagamentoItem;
use App\Models\Compra;
use App\Models\Venda;
use Illuminate\Support\Facades\DB;

class FormaPagamentoController extends Controller
{
    function listar()
    {
        $formas_pagamento = FormaPagamento::with('itens')->orderBy('descricao')->paginate(10);
        return view('listagem_forma_pagamento', compact('formas_pagamento'));
    }

    function novo()
    {
        $forma_pagamento = new FormaPagamento();
        $forma_pagamento->id = 0;
        $forma_pagamento->descricao = '';
        $forma_pagamento->numero_parcelas = 1;
        return view('formulario_forma_pagamento', compact('forma_pagamento'));
    }

    function salvar(FormaPagamentoRequest $request)
    {
        $forma_pagamento = $request->id == 0 ? new FormaPagamento() : FormaPagamento::findOrFail($request->id);
        if ($forma_pagamento->exists && $request->numero_parcelas < $forma_pagamento->itens()->count()) {
            return back()->withErrors(['numero_parcelas' => 'Remova as parcelas excedentes antes de diminuir o n�mero de parcelas.'])->withInput();
        }
        $forma_pagamento->descricao = $request->descricao;
        $forma_pagamento->numero_parcelas = $request->numero_parcelas;
        $forma_pagamento->save();
        return redirect('forma_pagamento/parcelas/'.$forma_pagamento->id)->with('sucesso', 'Forma de pagamento salva. Configure as parcelas.');
    }

    function editar($id)
    {
        $forma_pagamento = FormaPagamento::findOrFail($id);
        return view('formulario_forma_pagamento', compact('forma_pagamento'));
    }

    function excluir($id)
    {
        $forma_pagamento = FormaPagamento::findOrFail($id);
        if (Compra::where('forma_pagamento_id', $id)->exists() || Venda::where('forma_pagamento_id', $id)->exists()) {
            return back()->with('erro', 'Essa forma de pagamento j� est� vinculada a uma compra ou venda.');
        }
        DB::transaction(function () use ($forma_pagamento) {
            $forma_pagamento->itens()->delete();
            $forma_pagamento->delete();
        });
        return redirect('forma_pagamento/listar')->with('sucesso', 'Forma de pagamento exclu�da.');
    }

    function parcelas($id)
    {
        $forma_pagamento = FormaPagamento::with('itens')->findOrFail($id);
        $item = new FormaPagamentoItem();
        $item->id = 0;
        $item->forma_pagamento_id = $id;
        $item->porcentagem = '';
        $item->dia = 0;
        return view('formulario_parcelas', compact('forma_pagamento', 'item'));
    }

    function editarParcela($id)
    {
        $item = FormaPagamentoItem::findOrFail($id);
        $forma_pagamento = FormaPagamento::with('itens')->findOrFail($item->forma_pagamento_id);
        return view('formulario_parcelas', compact('forma_pagamento', 'item'));
    }

    function salvarParcela(FormaPagamentoItemRequest $request)
    {
        $forma_pagamento = FormaPagamento::findOrFail($request->forma_pagamento_id);
        $item = $request->id == 0 ? new FormaPagamentoItem() : FormaPagamentoItem::where('forma_pagamento_id', $forma_pagamento->id)->findOrFail($request->id);
        $consulta = $forma_pagamento->itens()->where('id', '!=', $item->id ?? 0);
        if ($consulta->count() >= $forma_pagamento->numero_parcelas) {
            return back()->withErrors(['porcentagem' => 'O n�mero de parcelas informado j� foi atingido.'])->withInput();
        }
        if (round($consulta->sum('porcentagem') + $request->porcentagem, 2) > 100) {
            return back()->withErrors(['porcentagem' => 'A soma das parcelas nao pode ultrapassar 100%.'])->withInput();
        }
        $item->forma_pagamento_id = $forma_pagamento->id;
        $item->porcentagem = $request->porcentagem;
        $item->dia = $request->dia;
        $item->save();
        return redirect('forma_pagamento/parcelas/'.$forma_pagamento->id)->with('sucesso', 'Parcela salva.');
    }

    function excluirParcela($id)
    {
        $item = FormaPagamentoItem::findOrFail($id);
        $forma_id = $item->forma_pagamento_id;
        $item->delete();
        return redirect('forma_pagamento/parcelas/'.$forma_id)->with('sucesso', 'Parcela exclu�da.');
    }
}
