@extends('template')

@section('conteudo')
    <h1>Relatório de contas a receber</h1>
    <p>O período considera a data da venda. As contas em aberto são classificadas pelo vencimento em relação à data de hoje.</p>
    <form method="GET" action="{{ url('conta_receber/relatorio') }}" class="row mb-3">
        <div class="col-md-4 mb-3"><label class="form-label" for="data_inicio">Data inicial da venda</label><input class="form-control" type="date" id="data_inicio" name="data_inicio" value="{{ $data_inicio }}"></div>
        <div class="col-md-4 mb-3"><label class="form-label" for="data_fim">Data final da venda</label><input class="form-control" type="date" id="data_fim" name="data_fim" value="{{ $data_fim }}"></div>
        <div class="col-md-4 align-self-end mb-3"><button class="btn btn-primary" type="submit">Consultar</button><a class="btn btn-outline-primary" href="{{ url('conta_receber/pdf').'?'.http_build_query(['data_inicio' => $data_inicio, 'data_fim' => $data_fim]) }}">Baixar PDF</a></div>
    </form>
    <div class="row mb-3">
        <div class="col-md-4"><div class="alert alert-danger">Não pagos vencidos: <strong>R$ {{ number_format($vencidos, 2, ',', '.') }}</strong></div></div>
        <div class="col-md-4"><div class="alert alert-warning">Não pagos a vencer: <strong>R$ {{ number_format($a_vencer, 2, ',', '.') }}</strong></div></div>
        <div class="col-md-4"><div class="alert alert-success">Pagos: <strong>R$ {{ number_format($pagos, 2, ',', '.') }}</strong></div></div>
    </div>
    <div class="table-responsive">
        @include('tabela_relatorio_contas')
    </div>
    <p><strong>Total do período: R$ {{ number_format($vencidos + $a_vencer + $pagos, 2, ',', '.') }}</strong></p>
@endsection
