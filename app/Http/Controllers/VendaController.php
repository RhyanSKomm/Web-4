<?php

namespace App\Http\Controllers;

use App\Http\Requests\VendaRequest;
use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\FormaPagamento;
use App\Models\ContaReceber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Mail\MensagemVenda;
use Illuminate\Support\Facades\Mail;

class VendaController extends Controller
{
    function listar()
    {
        $vendas = Venda::with('cliente', 'forma_pagamento')->orderByDesc('data')->orderByDesc('id')->paginate(10);
        return view('listagem_venda', compact('vendas'));
    }

    function novo()
    {
        $venda = new Venda();
        $venda->id = 0;
        $venda->documento = '';
        $venda->data = now();
        $venda->cliente_id = 0;
        $venda->forma_pagamento_id = 0;
        $venda->valor = 0;
        $venda->situacao = 'rascunho';
        $clientes = Cliente::orderBy('nome')->get();
        $formas_pagamento = FormaPagamento::orderBy('descricao')->get();
        return view('formulario_venda', compact('venda', 'clientes', 'formas_pagamento'));
    }

    function salvar(VendaRequest $request)
    {
        $venda = $request->id == 0 ? new Venda() : Venda::findOrFail($request->id);
        if ($venda->exists && $venda->situacao != 'rascunho') {
            return back()->with('erro', 'Uma opera�ao finalizada nao pode ser alterada.');
        }
        $venda->documento = $request->documento;
        $venda->cliente_id = $request->cliente_id;
        $venda->data = $request->data;
        $venda->forma_pagamento_id = $request->forma_pagamento_id;
        if (!$venda->exists) {
            $venda->valor = 0;
            $venda->situacao = 'rascunho';
        }
        $venda->save();
        return redirect('venda/itens/'.$venda->id);
    }

    function editar($id)
    {
        $venda = Venda::findOrFail($id);
        if ($venda->situacao != 'rascunho') {
            return redirect('venda/itens/'.$id);
        }
        $clientes = Cliente::orderBy('nome')->get();
        $formas_pagamento = FormaPagamento::orderBy('descricao')->get();
        return view('formulario_venda', compact('venda', 'clientes', 'formas_pagamento'));
    }

    function excluir($id)
    {
        $venda = Venda::findOrFail($id);
        if ($venda->situacao != 'rascunho') {
            return back()->with('erro', 'Uma opera�ao finalizada nao pode ser exclu�da.');
        }
        DB::transaction(function () use ($venda) {
            $venda->itens()->delete();
            $venda->delete();
        });
        return redirect('venda/listar')->with('sucesso', 'Venda exclu�da.');
    }

    function itens($id)
    {
        $venda = Venda::with('cliente', 'forma_pagamento', 'itens.produto', 'contas')->findOrFail($id);
        $produtos = Produto::orderBy('descricao')->get();
        $item = new VendaItem();
        $item->id = 0;
        $item->venda_id = $id;
        $item->produto_id = 0;
        $item->quantidade = 1;
        $item->valor_unitario = 0;
        return view('formulario_venda_itens', compact('venda', 'produtos', 'item'));
    }

    function editarItem($id)
    {
        $item = VendaItem::findOrFail($id);
        $venda = Venda::with('cliente', 'forma_pagamento', 'itens.produto', 'contas')->findOrFail($item->venda_id);
        if ($venda->situacao != 'rascunho') {
            return redirect('venda/itens/'.$venda->id)->with('erro', 'Opera�ao j� finalizada.');
        }
        $produtos = Produto::orderBy('descricao')->get();
        return view('formulario_venda_itens', compact('venda', 'produtos', 'item'));
    }

    function salvarItem(Request $request)
    {
        $request->validate([
            'venda_id' => ['required', 'exists:venda,id'],
            'produto_id' => ['required', 'exists:produto,id'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:1000000'],
            
        ], [
            'quantidade.min' => 'Informe pelo menos uma unidade.',
            'quantidade.integer' => 'A quantidade deve ser um n�mero inteiro.',
            'produto_id.exists' => 'Selecione um produto v�lido.',
        ]);
        $venda = Venda::findOrFail($request->venda_id);
        if ($venda->situacao != 'rascunho') {
            return back()->with('erro', 'Opera�ao j� finalizada.');
        }
        $item = $request->id == 0 ? new VendaItem() : VendaItem::where('venda_id', $venda->id)->findOrFail($request->id);
        if ($venda->itens()->where('produto_id', $request->produto_id)->where('id', '!=', $item->id ?? 0)->exists()) {
            return back()->withErrors(['produto_id' => 'Esse produto j� est� na opera�ao. Edite a quantidade do item existente.'])->withInput();
        }
        $produto = Produto::findOrFail($request->produto_id);
        if ($request->quantidade > $produto->quantidade_estoque) {
            return back()->withErrors(['quantidade' => 'Estoque insuficiente para esse produto.'])->withInput();
        }
        DB::transaction(function () use ($request, $item, $produto, $venda) {
            $item->venda_id = $venda->id;
            $item->produto_id = $produto->id;
            $item->quantidade = $request->quantidade;
            $item->valor_unitario = $produto->valor_venda;
            $item->valor_total = round($item->quantidade * $item->valor_unitario, 2);
            $item->save();
            $venda->valor = $venda->itens()->sum('valor_total');
            $venda->save();
        });
        return redirect('venda/itens/'.$venda->id)->with('sucesso', 'Produto salvo.');
    }

    function excluirItem($id)
    {
        $item = VendaItem::findOrFail($id);
        $venda = Venda::findOrFail($item->venda_id);
        if ($venda->situacao != 'rascunho') {
            return back()->with('erro', 'Opera�ao j� finalizada.');
        }
        DB::transaction(function () use ($item, $venda) {
            $item->delete();
            $venda->valor = $venda->itens()->sum('valor_total');
            $venda->save();
        });
        return redirect('venda/itens/'.$venda->id)->with('sucesso', 'Produto removido.');
    }

    function finalizar($id)
    {
        $alterada = DB::transaction(function () use ($id) {
            $venda = Venda::with('itens', 'forma_pagamento.itens')->findOrFail($id);
            if ($venda->situacao != 'rascunho') {
                return false;
            }
            if ($venda->itens->isEmpty()) {
                throw ValidationException::withMessages(['itens' => 'Adicione pelo menos um produto antes de finalizar.']);
            }
            $parcelas = $venda->forma_pagamento->itens()->orderBy('dia')->orderBy('id')->get();
            if ($parcelas->count() != $venda->forma_pagamento->numero_parcelas || round($parcelas->sum('porcentagem'), 2) != 100) {
                throw ValidationException::withMessages(['forma_pagamento_id' => 'Configure todas as parcelas da forma de pagamento e complete 100%.']);
            }
            foreach ($venda->itens as $item) {
                $produto = Produto::findOrFail($item->produto_id);
                if ($produto->quantidade_estoque < $item->quantidade) {
                    throw ValidationException::withMessages(['estoque' => 'Estoque insuficiente para '.$produto->descricao.'.']);
                }
            }
            foreach ($venda->itens as $item) {
                $produto = Produto::with('categoria')->findOrFail($item->produto_id);
                $produto->quantidade_estoque -= $item->quantidade;
                $produto->save();
            }
            $venda->valor = $venda->itens->sum('valor_total');
            $total_centavos = (int) round($venda->valor * 100);
            $distribuido = 0;
            $porcentagem_acumulada = 0;
            foreach ($parcelas as $indice => $parcela) {
                $porcentagem_acumulada += $parcela->porcentagem;
                $acumulado_centavos = $indice == $parcelas->count() - 1 ? $total_centavos : (int) round($total_centavos * $porcentagem_acumulada / 100);
                $conta = new ContaReceber();
                $conta->documento = $venda->documento.'/'.($indice + 1);
                $conta->cliente_id = $venda->cliente_id;
                $conta->venda_id = $venda->id;
                $conta->data_vencimento = $venda->data->copy()->addDays($parcela->dia)->toDateString();
                $conta->valor = ($acumulado_centavos - $distribuido) / 100;
                $conta->situacao = 'aberta';
                $conta->save();
                $distribuido = $acumulado_centavos;
            }
            $venda->situacao = 'finalizada';
            $venda->save();
            return true;
        });
        if (!$alterada) {
            return redirect('venda/itens/'.$id)->with('aviso', 'Essa opera�ao j� estava finalizada.');
        }
        return $this->encaminharEmail($id);
        return redirect('venda/itens/'.$id)->with('sucesso', 'Venda finalizada. Estoque e contas a receber atualizados.');
    }
    function enviarEmail($id)
    {
        $venda = Venda::findOrFail($id);
        if ($venda->situacao != 'finalizada') {
            return back()->with('erro', 'Finalize a venda antes de enviar o e-mail.');
        }
        return $this->encaminharEmail($id);
    }

    function encaminharEmail($id)
    {
        $venda = Venda::with('cliente', 'itens.produto', 'forma_pagamento', 'contas')->findOrFail($id);
        try {
            Mail::to($venda->cliente->email)->send(new MensagemVenda($venda));
            $venda->email_enviado_em = now();
            $venda->save();
        } catch (\Throwable $erro) {
            report($erro);
            return redirect('venda/itens/'.$id)->with('aviso', 'A venda est� finalizada, mas o e-mail nao foi enviado. Confira o SMTP e use o botao de reenviar e-mail.');
        }
        $mensagem = config('mail.default') == 'log'
            ? 'Venda finalizada. O e-mail foi registrado no arquivo de e-mails de teste.'
            : 'Venda finalizada e e-mail enviado ao cliente.';
        return redirect('venda/itens/'.$id)->with('sucesso', $mensagem);
    }
}
