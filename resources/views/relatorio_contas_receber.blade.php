@extends('template')

@section('conteudo')
    <h1>Relat�rio de contas a receber</h1>
    <p>O per�odo considera a data da venda. As contas em aberto sao classificadas pelo vencimento em rela�ao � data de hoje.</p>
    <form method="GET" action="{{ url('conta_receber/relatorio') }}" class="row mb-3">
        <div class="col-md-4 mb-3"><label class="form-label" for="data_inicio">Data inicial da venda</label><input class="form-control" type="date" id="data_inicio" name="data_inicio" value="{{ $data_inicio }}"></div>
        <div class="col-md-4 mb-3"><label class="form-label" for="data_fim">Data final da venda</label><input class="form-control" type="date" id="data_fim" name="data_fim" value="{{ $data_fim }}"></div>
        <div class="col-md-4 align-self-end mb-3"><button class="btn btn-primary" type="submit">Consultar</button><a class="btn btn-outline-primary" href="{{ url('conta_receber/pdf').'?'.http_build_query(['data_inicio' => $data_inicio, 'data_fim' => $data_fim]) }}">Baixar PDF</a></div>
    </form>
    <div class="row mb-3">
        <div class="col-md-4"><div class="alert alert-danger">Nao pagos vencidos: <strong>R$ {{ number_format($vencidos, 2, ',', '.') }}</strong></div></div>
        <div class="col-md-4"><div class="alert alert-warning">Nao pagos a vencer: <strong>R$ {{ number_format($a_vencer, 2, ',', '.') }}</strong></div></div>
        <div class="col-md-4"><div class="alert alert-success">Pagos: <strong>R$ {{ number_format($pagos, 2, ',', '.') }}</strong></div></div>
    </div>
    <div class="table-responsive">
        @include('tabela_relatorio_contas')
    </div>
    <p><strong>Total do per�odo: R$ {{ number_format($vencidos + $a_vencer + $pagos, 2, ',', '.') }}</strong></p>
@endsection
