<?php

declare(strict_types=1);

require __DIR__.'/../vendor/autoload.php';

try {
    $versao = getenv('APP_VERSAO');


    $roteador = new Roteador();
    $roteador->criarRota('GET', '/', new PaginaInicial($versao));

    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $caminho = $_SERVER['REQUEST_URI'] ?? '/';

    $resposta = $roteador->despachar(
        is_string($metodo) ? $metodo : 'GET',
        is_string($caminho) ? $caminho : '/',
    );
} catch (Throwable $erro) {
    error_log((string) $erro);

    $resposta = new Resposta(
        500,
        'Erro interno. Tente novamente mais tarde.',
        ['Content-Type' => 'text/plain; charset=utf-8'],
    );
}

http_response_code($resposta->status);

foreach ($resposta->cabecalhos as $nome => $valor) {
    header($nome . ': ' . $valor);
}

print $resposta->corpo;
