<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\CompraItem;
use App\Models\VendaItem;

class ProdutoController extends Controller
{
    function listar()
    {
        $produtos = Produto::orderBy('descricao')
            ->with('categoria')
            ->paginate(10);

        return view('listagem_produto', compact('produtos'));
    }

    function novo()
    {
        $produto = new Produto();
        $produto->id = 0;
        $produto->descricao = '';
        $produto->valor_compra = 0;
        $produto->valor_venda = 0;
        $produto->categoria_id = 0;
        $produto->quantidade_estoque = 0;

        $categorias = Categoria::orderBy('descricao')->get();

        return view('formulario_produto', compact('produto', 'categorias'));
    }

    function salvar(ProdutoRequest $request)
    {
        if ($request->id == 0) {
            $produto = new Produto();
        } else {
            $produto = Produto::find($request->id);
        }

        $produto->descricao = $request->descricao;
        $produto->valor_compra = $request->valor_compra;
        $produto->categoria_id = $request->categoria_id;
        $produto->quantidade_estoque = $request->quantidade_estoque;

        $categoria = Categoria::find($produto->categoria_id);

        $produto->valor_venda = round(
            $produto->valor_compra +
            ($produto->valor_compra * $categoria->margem_lucro / 100),
            2
        );

        $produto->save();

        return redirect('produto/listar');
    }

    function editar($id)
    {
        $produto = Produto::find($id);
        $categorias = Categoria::orderBy('descricao')->get();

        return view('formulario_produto', compact('produto', 'categorias'));
    }

    function excluir($id)
    {
        $produto = Produto::findOrFail($id);
        if (CompraItem::where('produto_id', $id)->exists() || VendaItem::where('produto_id', $id)->exists()) {
            return back()->with('erro', 'Esse produto est� vinculado a uma compra ou venda.');
        }
        $produto->delete();

        return redirect('produto/listar');
    }
}
