<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Contas a receber</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #aaa; padding: 5px; text-align: left; }
        th { background: #eee; }
        tr { page-break-inside: avoid; }
        thead { display: table-header-group; }
    </style>
</head>
<body>
    <h1>Relat�rio de contas a receber</h1>
    <p>Vendas de {{ date('d/m/Y', strtotime($data_inicio)) }} at� {{ date('d/m/Y', strtotime($data_fim)) }}.</p>
    <p>Nao pagos vencidos: <strong>R$ {{ number_format($vencidos, 2, ',', '.') }}</strong></p>
    <p>Nao pagos a vencer: <strong>R$ {{ number_format($a_vencer, 2, ',', '.') }}</strong></p>
    <p>Pagos: <strong>R$ {{ number_format($pagos, 2, ',', '.') }}</strong></p>
    @include('tabela_relatorio_contas')
    <p><strong>Total do per�odo: R$ {{ number_format($vencidos + $a_vencer + $pagos, 2, ',', '.') }}</strong></p>
</body>
</html>
