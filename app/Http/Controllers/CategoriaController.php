<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    function listar()
    {
        $categorias = Categoria::orderBy('descricao')->paginate(10);
        return view('listagem_categoria', compact('categorias'));
    }

    function novo()
    {
        $categoria = new Categoria();
        $categoria->id = 0;
        $categoria->descricao = '';
        $categoria->margem_lucro = 0;
        return view('formulario_categoria', compact('categoria'));
    }

    function salvar(CategoriaRequest $request)
    {
        DB::transaction(function () use ($request) {
            $categoria = $request->id == 0 ? new Categoria() : Categoria::findOrFail($request->id);
            $categoria->descricao = $request->descricao;
            $categoria->margem_lucro = $request->margem_lucro;
            $categoria->save();
            $produtos = Produto::where('categoria_id', $categoria->id)->get();
            foreach ($produtos as $produto) {
                $produto->valor_venda = round($produto->valor_compra + ($produto->valor_compra * $categoria->margem_lucro / 100), 2);
                $produto->save();
            }
        });
        return redirect('categoria/listar')->with('sucesso', 'Categoria salva e pre�os dos produtos atualizados.');
    }

    function editar($id)
    {
        $categoria = Categoria::findOrFail($id);
        return view('formulario_categoria', compact('categoria'));
    }

    function excluir($id)
    {
        $categoria = Categoria::findOrFail($id);
        if (Produto::where('categoria_id', $id)->exists() || Cliente::where('categoria_id', $id)->exists()) {
            return back()->with('erro', 'Essa categoria est� vinculada a produtos ou clientes.');
        }
        $categoria->delete();
        return redirect('categoria/listar')->with('sucesso', 'Categoria exclu�da.');
    }
}
