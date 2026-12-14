<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompraRequest;
use App\Models\Compra;
use App\Models\CompraItem;
use App\Models\Fornecedor;
use App\Models\Produto;
use App\Models\FormaPagamento;
use App\Models\ContaPagar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;


class CompraController extends Controller
{
    function listar()
    {
        $compras = Compra::with('fornecedor', 'forma_pagamento')->orderByDesc('data')->orderByDesc('id')->paginate(10);
        return view('listagem_compra', compact('compras'));
    }

    function novo()
    {
        $compra = new Compra();
        $compra->id = 0;
        $compra->documento = '';
        $compra->data = now();
        $compra->fornecedor_id = 0;
        $compra->forma_pagamento_id = 0;
        $compra->valor = 0;
        $compra->situacao = 'rascunho';
        $fornecedors = Fornecedor::orderBy('nome')->get();
        $formas_pagamento = FormaPagamento::orderBy('descricao')->get();
        return view('formulario_compra', compact('compra', 'fornecedors', 'formas_pagamento'));
    }

    function salvar(CompraRequest $request)
    {
        $compra = $request->id == 0 ? new Compra() : Compra::findOrFail($request->id);
        if ($compra->exists && $compra->situacao != 'rascunho') {
            return back()->with('erro', 'Uma opera�ao finalizada nao pode ser alterada.');
        }
        $compra->documento = $request->documento;
        $compra->fornecedor_id = $request->fornecedor_id;
        $compra->data = $request->data;
        $compra->forma_pagamento_id = $request->forma_pagamento_id;
        if (!$compra->exists) {
            $compra->valor = 0;
            $compra->situacao = 'rascunho';
        }
        $compra->save();
        return redirect('compra/itens/'.$compra->id);
    }

    function editar($id)
    {
        $compra = Compra::findOrFail($id);
        if ($compra->situacao != 'rascunho') {
            return redirect('compra/itens/'.$id);
        }
        $fornecedors = Fornecedor::orderBy('nome')->get();
        $formas_pagamento = FormaPagamento::orderBy('descricao')->get();
        return view('formulario_compra', compact('compra', 'fornecedors', 'formas_pagamento'));
    }

    function excluir($id)
    {
        $compra = Compra::findOrFail($id);
        if ($compra->situacao != 'rascunho') {
            return back()->with('erro', 'Uma opera�ao finalizada nao pode ser exclu�da.');
        }
        DB::transaction(function () use ($compra) {
            $compra->itens()->delete();
            $compra->delete();
        });
        return redirect('compra/listar')->with('sucesso', 'Compra exclu�da.');
    }

    function itens($id)
    {
        $compra = Compra::with('fornecedor', 'forma_pagamento', 'itens.produto', 'contas')->findOrFail($id);
        $produtos = Produto::orderBy('descricao')->get();
        $item = new CompraItem();
        $item->id = 0;
        $item->compra_id = $id;
        $item->produto_id = 0;
        $item->quantidade = 1;
        $item->valor_unitario = 0;
        return view('formulario_compra_itens', compact('compra', 'produtos', 'item'));
    }

    function editarItem($id)
    {
        $item = CompraItem::findOrFail($id);
        $compra = Compra::with('fornecedor', 'forma_pagamento', 'itens.produto', 'contas')->findOrFail($item->compra_id);
        if ($compra->situacao != 'rascunho') {
            return redirect('compra/itens/'.$compra->id)->with('erro', 'Opera�ao j� finalizada.');
        }
        $produtos = Produto::orderBy('descricao')->get();
        return view('formulario_compra_itens', compact('compra', 'produtos', 'item'));
    }

    function salvarItem(Request $request)
    {
        $request->validate([
            'compra_id' => ['required', 'exists:compra,id'],
            'produto_id' => ['required', 'exists:produto,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:1000000'],
            'valor_unitario' => ['required', 'numeric', 'min:0', 'max:999999.99', 'decimal:0,2'],
        ], [
            'quantidade.min' => 'Informe pelo menos uma unidade.',
            'quantidade.integer' => 'A quantidade deve ser um n�mero inteiro.',
            'produto_id.exists' => 'Selecione um produto v�lido.',
        ]);
        $compra = Compra::findOrFail($request->compra_id);
        if ($compra->situacao != 'rascunho') {
            return back()->with('erro', 'Opera�ao j� finalizada.');
        }
        $item = $request->id == 0 ? new CompraItem() : CompraItem::where('compra_id', $compra->id)->findOrFail($request->id);
        if ($compra->itens()->where('produto_id', $request->produto_id)->where('id', '!=', $item->id ?? 0)->exists()) {
            return back()->withErrors(['produto_id' => 'Esse produto j� est� na opera�ao. Edite a quantidade do item existente.'])->withInput();
        }
        $produto = Produto::findOrFail($request->produto_id);
        
        DB::transaction(function () use ($request, $item, $produto, $compra) {
            $item->compra_id = $compra->id;
            $item->produto_id = $produto->id;
            $item->quantidade = $request->quantidade;
            $item->valor_unitario = $request->valor_unitario;
            $item->valor_total = round($item->quantidade * $item->valor_unitario, 2);
            $item->save();
            $compra->valor = $compra->itens()->sum('valor_total');
            $compra->save();
        });
        return redirect('compra/itens/'.$compra->id)->with('sucesso', 'Produto salvo.');
    }

    function excluirItem($id)
    {
        $item = CompraItem::findOrFail($id);
        $compra = Compra::findOrFail($item->compra_id);
        if ($compra->situacao != 'rascunho') {
            return back()->with('erro', 'Opera�ao j� finalizada.');
        }
        DB::transaction(function () use ($item, $compra) {
            $item->delete();
            $compra->valor = $compra->itens()->sum('valor_total');
            $compra->save();
        });
        return redirect('compra/itens/'.$compra->id)->with('sucesso', 'Produto removido.');
    }

    function finalizar($id)
    {
        $alterada = DB::transaction(function () use ($id) {
            $compra = Compra::with('itens', 'forma_pagamento.itens')->findOrFail($id);
            if ($compra->situacao != 'rascunho') {
                return false;
            }
            if ($compra->itens->isEmpty()) {
                throw ValidationException::withMessages(['itens' => 'Adicione pelo menos um produto antes de finalizar.']);
            }
            $parcelas = $compra->forma_pagamento->itens()->orderBy('dia')->orderBy('id')->get();
            if ($parcelas->count() != $compra->forma_pagamento->numero_parcelas || round($parcelas->sum('porcentagem'), 2) != 100) {
                throw ValidationException::withMessages(['forma_pagamento_id' => 'Configure todas as parcelas da forma de pagamento e complete 100%.']);
            }
            
            foreach ($compra->itens as $item) {
                $produto = Produto::with('categoria')->findOrFail($item->produto_id);
                $produto->quantidade_estoque += $item->quantidade;
                $produto->valor_compra = $item->valor_unitario;
                $produto->valor_venda = round($produto->valor_compra + ($produto->valor_compra * $produto->categoria->margem_lucro / 100), 2);
                $produto->save();
            }
            $compra->valor = $compra->itens->sum('valor_total');
            $total_centavos = (int) round($compra->valor * 100);
            $distribuido = 0;
            $porcentagem_acumulada = 0;
            foreach ($parcelas as $indice => $parcela) {
                $porcentagem_acumulada += $parcela->porcentagem;
                $acumulado_centavos = $indice == $parcelas->count() - 1 ? $total_centavos : (int) round($total_centavos * $porcentagem_acumulada / 100);
                $conta = new ContaPagar();
                $conta->documento = $compra->documento.'/'.($indice + 1);
                $conta->fornecedor_id = $compra->fornecedor_id;
                $conta->compra_id = $compra->id;
                $conta->data_vencimento = $compra->data->copy()->addDays($parcela->dia)->toDateString();
                $conta->valor = ($acumulado_centavos - $distribuido) / 100;
                $conta->situacao = 'aberta';
                $conta->save();
                $distribuido = $acumulado_centavos;
            }
            $compra->situacao = 'finalizada';
            $compra->save();
            return true;
        });
        if (!$alterada) {
            return redirect('compra/itens/'.$id)->with('aviso', 'Essa opera�ao j� estava finalizada.');
        }
        
        return redirect('compra/itens/'.$id)->with('sucesso', 'Compra finalizada. Estoque e contas a pagar atualizados.');
    }
    
}
