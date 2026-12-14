<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AtendimentoController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\FormaPagamentoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\ContaPagarController;
use App\Http\Controllers\ContaReceberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::middleware('auth')->group(function () {
    Route::get('/cliente/foto/{id}', [ClienteController::class, 'foto']);
    Route::get('/forma_pagamento/parcelas/{id}', [FormaPagamentoController::class, 'parcelas']);
    Route::post('/forma_pagamento/parcela/salvar', [FormaPagamentoController::class, 'salvarParcela']);
    Route::get('/forma_pagamento/parcela/editar/{id}', [FormaPagamentoController::class, 'editarParcela']);
    Route::get('/forma_pagamento/parcela/excluir/{id}', [FormaPagamentoController::class, 'excluirParcela']);
    Route::get('/compra/listar', [CompraController::class, 'listar']);
    Route::get('/compra/novo', [CompraController::class, 'novo']);
    Route::post('/compra/salvar', [CompraController::class, 'salvar']);
    Route::get('/compra/editar/{id}', [CompraController::class, 'editar']);
    Route::get('/compra/excluir/{id}', [CompraController::class, 'excluir']);
    Route::get('/compra/itens/{id}', [CompraController::class, 'itens']);
    Route::post('/compra/item/salvar', [CompraController::class, 'salvarItem']);
    Route::get('/compra/item/editar/{id}', [CompraController::class, 'editarItem']);
    Route::get('/compra/item/excluir/{id}', [CompraController::class, 'excluirItem']);
    Route::post('/compra/finalizar/{id}', [CompraController::class, 'finalizar']);

    Route::get('/venda/listar', [VendaController::class, 'listar']);
    Route::get('/venda/novo', [VendaController::class, 'novo']);
    Route::post('/venda/salvar', [VendaController::class, 'salvar']);
    Route::get('/venda/editar/{id}', [VendaController::class, 'editar']);
    Route::get('/venda/excluir/{id}', [VendaController::class, 'excluir']);
    Route::get('/venda/itens/{id}', [VendaController::class, 'itens']);
    Route::post('/venda/item/salvar', [VendaController::class, 'salvarItem']);
    Route::get('/venda/item/editar/{id}', [VendaController::class, 'editarItem']);
    Route::get('/venda/item/excluir/{id}', [VendaController::class, 'excluirItem']);
    Route::post('/venda/finalizar/{id}', [VendaController::class, 'finalizar']);

    Route::post('/venda/email/{id}', [VendaController::class, 'enviarEmail']);
    Route::get('/conta_pagar/listar', [ContaPagarController::class, 'listar']);
    Route::get('/conta_pagar/baixa/{id}', [ContaPagarController::class, 'baixa']);
    Route::post('/conta_pagar/baixar', [ContaPagarController::class, 'baixar']);
    Route::get('/conta_receber/listar', [ContaReceberController::class, 'listar']);
    Route::get('/conta_receber/baixa/{id}', [ContaReceberController::class, 'baixa']);
    Route::post('/conta_receber/baixar', [ContaReceberController::class, 'baixar']);
    Route::get('/conta_receber/relatorio', [ContaReceberController::class, 'relatorio']);
    Route::get('/conta_receber/pdf', [ContaReceberController::class, 'pdf']);










    Route::get('/categoria/listar', [CategoriaController::class, 'listar']);
    Route::get('/categoria/novo', [CategoriaController::class, 'novo']);
    Route::post('/categoria/salvar', [CategoriaController::class, 'salvar']);
    Route::get('/categoria/editar/{id}', [CategoriaController::class, 'editar']);
    Route::get('/categoria/excluir/{id}', [CategoriaController::class, 'excluir']);

    Route::get('/produto/listar', [ProdutoController::class, 'listar']);
    Route::get('/produto/novo', [ProdutoController::class, 'novo']);
    Route::post('/produto/salvar', [ProdutoController::class, 'salvar']);
    Route::get('/produto/editar/{id}', [ProdutoController::class, 'editar']);
    Route::get('/produto/excluir/{id}', [ProdutoController::class, 'excluir']);

    Route::get('/fornecedor/listar', [FornecedorController::class, 'listar']);
    Route::get('/fornecedor/novo', [FornecedorController::class, 'novo']);
    Route::post('/fornecedor/salvar', [FornecedorController::class, 'salvar']);
    Route::get('/fornecedor/editar/{id}', [FornecedorController::class, 'editar']);
    Route::get('/fornecedor/excluir/{id}', [FornecedorController::class, 'excluir']);

    Route::get('/forma_pagamento/listar', [FormaPagamentoController::class, 'listar']);
    Route::get('/forma_pagamento/novo', [FormaPagamentoController::class, 'novo']);
    Route::post('/forma_pagamento/salvar', [FormaPagamentoController::class, 'salvar']);
    Route::get('/forma_pagamento/editar/{id}', [FormaPagamentoController::class, 'editar']);
    Route::get('/forma_pagamento/excluir/{id}', [FormaPagamentoController::class, 'excluir']);

    Route::get('/cliente/listar', [ClienteController::class, 'listar']);
    Route::get('/cliente/relatorio', [ClienteController::class, 'relatorio']);
    Route::get('/cliente/email/{id}', [ClienteController::class, 'email']);
    Route::post('/cliente/enviaremail', [ClienteController::class, 'enviaremail']);
    Route::get('/cliente/novo', [ClienteController::class, 'novo']);
    Route::post('/cliente/salvar', [ClienteController::class, 'salvar']);
    Route::get('/cliente/editar/{id}', [ClienteController::class, 'editar']);
    Route::get('/cliente/excluir/{id}', [ClienteController::class, 'excluir']);

    Route::get('/atendimento/listar', [AtendimentoController::class, 'listar']);
    Route::get('/atendimento/novo', [AtendimentoController::class, 'novo']);
    Route::post('/atendimento/salvar', [AtendimentoController::class, 'salvar']);
    Route::get('/atendimento/editar/{id}', [AtendimentoController::class, 'editar']);
    Route::get('/atendimento/excluir/{id}', [AtendimentoController::class, 'excluir']);
    Route::get('/atendimento/servicos/{id}', [AtendimentoController::class, 'servicos']);
    Route::post('/atendimento/servicos/salvar', [AtendimentoController::class, 'salvarServico']);
    Route::get('/atendimento/servico/excluir/{id}', [AtendimentoController::class, 'excluirServico']);
    Route::get('/atendimento/servico/editar/{id}', [AtendimentoController::class, 'editarServico']);
});

require __DIR__.'/auth.php';
