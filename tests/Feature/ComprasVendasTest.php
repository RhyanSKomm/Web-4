<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use App\Mail\MensagemVenda;
use App\Models\User;
use App\Models\Produto;
use App\Models\Compra;
use App\Models\Venda;
use App\Models\CompraItem;
use App\Models\VendaItem;
use App\Models\FormaPagamento;
use App\Models\FormaPagamentoItem;
use App\Models\ContaPagar;
use App\Models\ContaReceber;
use App\Models\Cliente;

class ComprasVendasTest extends TestCase
{
    use RefreshDatabase;

    private int $categoria;
    private int $produto;
    private int $fornecedor;
    private int $cliente;
    private int $forma;

    protected function beforeRefreshingDatabase()
    {
        if (config('database.connections.sqlite.database') !== ':memory:') {
            throw new \RuntimeException('Os testes devem usar SQLite em memória.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->categoria = DB::table('categoria')->insertGetId(['descricao' => 'Categoria teste', 'margem_lucro' => 25]);
        $this->produto = DB::table('produto')->insertGetId([
            'descricao' => 'Produto teste', 'categoria_id' => $this->categoria,
            'valor_compra' => 100, 'valor_venda' => 125, 'quantidade_estoque' => 0,
        ]);
        $dados = ['nome' => 'Pessoa teste', 'documento' => 'TESTE-001', 'email' => 'pessoa@example.test', 'endereco' => 'Endereco teste', 'telefone' => '67999999999'];
        $this->fornecedor = DB::table('fornecedor')->insertGetId($dados);
        $this->cliente = DB::table('cliente')->insertGetId($dados + ['categoria_id' => $this->categoria, 'foto' => '']);
        $this->forma = $this->pagamento([[50, 30], [50, 60]]);
    }

    private function pagamento(array $parcelas): int
    {
        $id = DB::table('forma_pagamento')->insertGetId(['descricao' => 'Pagamento teste', 'numero_parcelas' => count($parcelas)]);
        foreach ($parcelas as [$porcentagem, $dia]) {
            DB::table('forma_pagamento_item')->insert(['forma_pagamento_id' => $id, 'porcentagem' => $porcentagem, 'dia' => $dia]);
        }
        return $id;
    }

    private function operacao(string $tipo, ?int $forma = null): int
    {
        $pessoa = $tipo === 'compra' ? 'fornecedor_id' : 'cliente_id';
        $dados = [
            'id' => 0, 'documento' => strtoupper($tipo).'-TESTE',
            'data' => date('Y-m-d'), 'forma_pagamento_id' => $forma ?? $this->forma,
            $pessoa => $tipo === 'compra' ? $this->fornecedor : $this->cliente,
        ];
        $this->post('/'.$tipo.'/salvar', $dados)->assertSessionHasNoErrors();
        return (int) DB::table($tipo)->max('id');
    }

    private function item(string $tipo, int $id, int $quantidade, float $valor = 100, ?int $produto = null): void
    {
        $this->post('/'.$tipo.'/item/salvar', [
            'id' => 0, $tipo.'_id' => $id, 'produto_id' => $produto ?? $this->produto,
            'quantidade' => $quantidade, 'valor_unitario' => $valor,
        ])->assertSessionHasNoErrors()->assertRedirect('/'.$tipo.'/itens/'.$id);
    }

    public function test_compra_venda_parcelas_baixas_e_recalculo_de_preco(): void
    {
        $compra = $this->operacao('compra');
        $this->item('compra', $compra, 10);
        $this->assertSame(0, Produto::find($this->produto)->quantidade_estoque);
        $this->post('/compra/finalizar/'.$compra)->assertSessionHasNoErrors();
        $produto = Produto::find($this->produto);
        $this->assertSame(10, $produto->quantidade_estoque);
        $this->assertEquals(100, $produto->valor_compra);
        $this->assertEquals(125, $produto->valor_venda);
        $this->assertEquals(1000, ContaPagar::sum('valor'));
        $this->assertSame(2, ContaPagar::count());
        $this->assertSame(now()->addDays(30)->toDateString(), ContaPagar::first()->data_vencimento->toDateString());
        $this->post('/compra/finalizar/'.$compra)->assertSessionHasNoErrors();
        $this->assertSame(10, Produto::find($this->produto)->quantidade_estoque);
        $this->assertSame(2, ContaPagar::count());

        $venda = $this->operacao('venda');
        $this->item('venda', $venda, 2, 0.01);
        $this->assertEquals(125, VendaItem::first()->valor_unitario);
        $this->post('/venda/finalizar/'.$venda)->assertSessionHasNoErrors();
        $this->assertSame(8, Produto::find($this->produto)->quantidade_estoque);
        $this->assertSame(2, ContaReceber::count());
        $this->assertEquals(250, ContaReceber::sum('valor'));
        Mail::assertSent(MensagemVenda::class, 1);
        Mail::assertSent(MensagemVenda::class, fn ($mail) => $mail->hasTo('pessoa@example.test') && $mail->venda->id === $venda);
        $html = (new MensagemVenda(Venda::with('cliente', 'itens.produto', 'forma_pagamento', 'contas')->findOrFail($venda)))->render();
        $this->assertStringContainsString('Produto teste', $html);
        $this->assertStringContainsString('125,00', $html);
        $this->post('/venda/finalizar/'.$venda)->assertSessionHasNoErrors();
        $this->assertSame(8, Produto::find($this->produto)->quantidade_estoque);
        $this->assertSame(2, ContaReceber::count());
        Mail::assertSent(MensagemVenda::class, 1);

        $conta_pagar = ContaPagar::first();
        $conta_receber = ContaReceber::first();
        $this->post('/conta_pagar/baixar', ['id' => $conta_pagar->id, 'data_pagamento' => date('Y-m-d')])->assertSessionHasNoErrors();
        $this->post('/conta_receber/baixar', ['id' => $conta_receber->id, 'data_pagamento' => date('Y-m-d')])->assertSessionHasNoErrors();
        $this->assertNotNull($conta_pagar->fresh()->data_pagamento);
        $this->assertNotNull($conta_receber->fresh()->data_pagamento);
        $this->assertSame(1, ContaReceber::whereNull('data_pagamento')->count());
        $this->post('/categoria/salvar', ['id' => $this->categoria, 'descricao' => 'Categoria teste', 'margem_lucro' => 30])->assertSessionHasNoErrors();
        $this->assertEquals(130, Produto::find($this->produto)->valor_venda);
        $this->assertEquals(125, VendaItem::first()->valor_unitario);
        $this->assertEquals(250, ContaReceber::sum('valor'));
        foreach (['compra', 'venda'] as $tipo) {
            $id = $tipo == 'compra' ? $compra : $venda;
            $this->get('/'.$tipo.'/listar')->assertOk();
            $this->get('/'.$tipo.'/itens/'.$id)->assertOk();
        }
        $this->get('/conta_pagar/listar')->assertOk();
        $this->get('/conta_receber/listar')->assertOk();
    }

    public function test_estoque_insuficiente_impede_toda_a_finalizacao(): void
    {
        DB::table('produto')->where('id', $this->produto)->update(['quantidade_estoque' => 5]);
        $outro = DB::table('produto')->insertGetId(['descricao' => 'Segundo produto', 'categoria_id' => $this->categoria, 'valor_compra' => 10, 'valor_venda' => 12.5, 'quantidade_estoque' => 5]);
        $venda = $this->operacao('venda');
        $this->item('venda', $venda, 2);
        $this->item('venda', $venda, 2, 0, $outro);
        DB::table('produto')->where('id', $outro)->update(['quantidade_estoque' => 0]);
        $this->from('/venda/itens/'.$venda)->post('/venda/finalizar/'.$venda)->assertSessionHasErrors('estoque');
        $this->assertSame(5, Produto::find($this->produto)->quantidade_estoque);
        $this->assertSame('rascunho', Venda::find($venda)->situacao);
        $this->assertSame(0, ContaReceber::count());
        Mail::assertNothingSent();
    }

    public function test_parcelamento_incompleto_bloqueia_operacao_e_centesimos_fecham(): void
    {
        $forma = $this->pagamento([[50, 0]]);
        $compra = $this->operacao('compra', $forma);
        $this->item('compra', $compra, 1);
        $this->from('/compra/itens/'.$compra)->post('/compra/finalizar/'.$compra)->assertSessionHasErrors('forma_pagamento_id');
        $this->assertSame(0, ContaPagar::count());
        $this->assertSame(0, Produto::find($this->produto)->quantidade_estoque);
        $this->app['session']->flush();
        $forma = $this->pagamento([[25, 0], [25, 1], [25, 2], [25, 3]]);
        $compra = $this->operacao('compra', $forma);
        $this->item('compra', $compra, 1, 0.02);
        $this->post('/compra/finalizar/'.$compra)->assertSessionHasNoErrors();
        $this->assertSame(4, ContaPagar::count());
        $this->assertEquals(0.02, ContaPagar::sum('valor'));
        $this->assertGreaterThanOrEqual(0, ContaPagar::min('valor'));
    }

    public function test_configuracao_de_parcelas_e_edicao_dos_itens(): void
    {
        $this->post('/forma_pagamento/salvar', ['id' => 0, 'descricao' => 'À vista', 'numero_parcelas' => 1])->assertSessionHasNoErrors();
        $forma = FormaPagamento::latest('id')->first();
        $this->post('/forma_pagamento/parcela/salvar', ['id' => 0, 'forma_pagamento_id' => $forma->id, 'porcentagem' => 100, 'dia' => 0])->assertSessionHasNoErrors();
        $this->get('/forma_pagamento/parcelas/'.$forma->id)->assertOk()->assertSee('pronta para uso');
        $this->from('/forma_pagamento/parcelas/'.$forma->id)->post('/forma_pagamento/parcela/salvar', ['id' => 0, 'forma_pagamento_id' => $forma->id, 'porcentagem' => 1, 'dia' => 30])->assertSessionHasErrors('porcentagem');
        $this->assertSame(1, $forma->itens()->count());
        $this->app['session']->flush();
        $compra = $this->operacao('compra');
        $this->item('compra', $compra, 2, 100);
        $item = CompraItem::first();
        $this->get('/compra/item/editar/'.$item->id)->assertOk();
        $this->post('/compra/item/salvar', ['id' => $item->id, 'compra_id' => $compra, 'produto_id' => $this->produto, 'quantidade' => 3, 'valor_unitario' => 80])->assertSessionHasNoErrors();
        $this->assertEquals(240, Compra::find($compra)->valor);
        $this->get('/compra/item/excluir/'.$item->id)->assertRedirect();
        $this->assertEquals(0, Compra::find($compra)->valor);
        $this->assertSame(0, Produto::find($this->produto)->quantidade_estoque);
    }

    public function test_relatorio_usa_data_da_venda_e_totaliza_as_tres_situacoes(): void
    {
        $data = now()->subDays(60)->toDateString();
        $venda = DB::table('venda')->insertGetId(['documento' => 'VENDA-RELATORIO', 'cliente_id' => $this->cliente, 'data' => $data.' 00:00:00', 'forma_pagamento_id' => $this->forma, 'valor' => 60, 'situacao' => 'finalizada']);
        foreach ([[10, now()->subDay(), null], [20, now()->addDay(), null], [30, now()->subDay(), date('Y-m-d')]] as [$valor, $vencimento, $pagamento]) {
            DB::table('conta_receber')->insert(['documento' => 'REL-'.$valor, 'cliente_id' => $this->cliente, 'venda_id' => $venda, 'valor' => $valor, 'data_vencimento' => $vencimento->toDateString(), 'data_pagamento' => $pagamento, 'situacao' => $pagamento ? 'paga' : 'aberta']);
        }
        $fora = DB::table('venda')->insertGetId(['documento' => 'FORA', 'cliente_id' => $this->cliente, 'data' => now()->subDays(200)->toDateString(), 'forma_pagamento_id' => $this->forma, 'valor' => 999, 'situacao' => 'finalizada']);
        DB::table('conta_receber')->insert(['documento' => 'FORA', 'cliente_id' => $this->cliente, 'venda_id' => $fora, 'valor' => 999, 'data_vencimento' => date('Y-m-d'), 'situacao' => 'aberta']);
        $query = '?data_inicio='.$data.'&data_fim='.$data;
        $this->get('/conta_receber/relatorio'.$query)->assertOk()->assertViewHas('vencidos', 10)->assertViewHas('a_vencer', 20)->assertViewHas('pagos', 30)->assertViewHas('contas', fn ($contas) => $contas->count() === 3);
        $pdf = $this->get('/conta_receber/pdf'.$query)->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->get('/conta_receber/relatorio?data_inicio=2026-12-20&data_fim=2026-12-01')->assertSessionHasErrors('data_fim');
    }

    public function test_upload_documento_e_validacao_do_cliente(): void
    {
        $dados = ['id' => 0, 'nome' => 'Cliente foto', 'documento' => 'DOC-123', 'email' => 'foto@example.test', 'endereco' => 'Rua teste', 'telefone' => '67999999999', 'categoria_id' => $this->categoria, 'arquivo' => UploadedFile::fake()->image('foto.jpg')];
        $this->post('/cliente/salvar', $dados)->assertSessionHasNoErrors()->assertRedirect('/cliente/listar');
        $cliente = Cliente::where('documento', 'DOC-123')->firstOrFail();
        Storage::disk('public')->assertExists('fotos/'.$cliente->foto);
        $this->get('/cliente/foto/'.$cliente->id)->assertOk();
        $this->get('/cliente/editar/'.$cliente->id)->assertOk()->assertSee('DOC-123');
        $dados['arquivo'] = UploadedFile::fake()->create('programa.exe', 10);
        $this->from('/cliente/novo')->post('/cliente/salvar', $dados)->assertSessionHasErrors('arquivo');
    }

    public function test_venda_permanece_finalizada_se_email_falhar_e_pode_reenviar(): void
    {
        DB::table('produto')->where('id', $this->produto)->update(['quantidade_estoque' => 2]);
        $venda = $this->operacao('venda');
        $this->item('venda', $venda, 1);
        Mail::shouldReceive('to')->once()->andReturnSelf();
        Mail::shouldReceive('send')->once()->andThrow(new \RuntimeException('Falha SMTP simulada'));
        $this->post('/venda/finalizar/'.$venda)->assertSessionHas('aviso');
        $this->assertSame('finalizada', Venda::find($venda)->situacao);
        $this->assertSame(1, Produto::find($this->produto)->quantidade_estoque);
        $this->assertSame(2, ContaReceber::count());
        Mail::swap(new \Illuminate\Mail\MailManager($this->app));
        Mail::fake();
        $this->post('/venda/email/'.$venda)->assertRedirect('/venda/itens/'.$venda);
        Mail::assertSent(MensagemVenda::class, 1);
        $this->assertNotNull(Venda::find($venda)->email_enviado_em);
    }

    public function test_registros_usados_nao_podem_ser_excluidos(): void
    {
        $compra = $this->operacao('compra');
        $this->item('compra', $compra, 1);
        $this->operacao('venda');
        foreach ([
            'categoria/excluir/'.$this->categoria,
            'produto/excluir/'.$this->produto,
            'fornecedor/excluir/'.$this->fornecedor,
            'cliente/excluir/'.$this->cliente,
            'forma_pagamento/excluir/'.$this->forma,
        ] as $url) {
            $this->get('/'.$url)->assertSessionHas('erro');
        }
        $this->assertDatabaseHas('produto', ['id' => $this->produto]);
        $this->assertDatabaseHas('fornecedor', ['id' => $this->fornecedor]);
        $this->assertDatabaseHas('cliente', ['id' => $this->cliente]);
    }

    public function test_telas_e_operacoes_exigem_login(): void
    {
        $this->post('/logout')->assertRedirect('/');
        foreach (['compra/listar', 'venda/listar', 'conta_pagar/listar', 'conta_receber/listar', 'conta_receber/relatorio', 'forma_pagamento/parcelas/'.$this->forma] as $url) {
            $this->get('/'.$url)->assertRedirect('/login');
        }
        $this->post('/compra/finalizar/1')->assertRedirect('/login');
        $this->post('/venda/finalizar/1')->assertRedirect('/login');
    }
}
