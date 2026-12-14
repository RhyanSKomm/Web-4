<?php

chdir(dirname(__DIR__));

foreach ([
    'APP_ENV' => 'testing',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'MAIL_MAILER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'BCRYPT_ROUNDS' => '4',
] as $chave => $valor) {
    putenv($chave.'='.$valor);
    $_ENV[$chave] = $valor;
    $_SERVER[$chave] = $valor;
}

require 'vendor/autoload.php';

PHPUnit\TextUI\Configuration\Registry::init(
    (new PHPUnit\TextUI\CliArguments\Builder())->fromParameters(['phpunit']),
    (new PHPUnit\TextUI\XmlConfiguration\Loader())->load('phpunit.xml')
);

require 'tests/Feature/ComprasVendasTest.php';

class VerificacaoFluxos extends Tests\Feature\ComprasVendasTest
{
    public function executar($metodo): void
    {
        $this->setUp();
        try {
            $this->$metodo();
        } finally {
            $this->tearDown();
        }
    }
}

$total = 0;
$falhas = 0;
foreach (get_class_methods(Tests\Feature\ComprasVendasTest::class) as $metodo) {
    if (!str_starts_with($metodo, 'test_')) {
        continue;
    }
    $total++;
    try {
        (new VerificacaoFluxos($metodo))->executar($metodo);
        echo "PASS: $metodo\n";
    } catch (Throwable $erro) {
        $falhas++;
        echo "FAIL: $metodo\n".substr($erro->getMessage(), 0, 5000)."\n";
        echo $erro->getFile().':'.$erro->getLine()."\n";
    }
}
echo "$total cenarios, $falhas falhas.\n";
exit($falhas ? 1 : 0);
