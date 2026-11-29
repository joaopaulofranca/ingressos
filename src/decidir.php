<?php

declare(strict_types=1);

function decidir(string $caminho, string $versao): array
{
<<<<<<< HEAD
    $caminho = parse_url(
        $caminho,
        PHP_URL_PATH
    );

    return match ($caminho) {
=======
    return match (parse_url($caminho, PHP_URL_PATH)) {
>>>>>>> 50d5df0 (refactor: simplifica leitura do caminho na função decidir)
        '/' => [
            'status' => 200,
            'cabecalhos' => ['Content-Type' => 'text/plain; charset=utf-8'],
            'corpo' => 'Ingressos',
        ],
        '/saude' => [
            'status' => 200,
            'cabecalhos' => ['Content-Type' => 'application/json'],
            'corpo' => json_encode(['status' => 'ok', 'versao' => $versao], JSON_THROW_ON_ERROR),
        ],
        '/teste' => [
            'status' => 200,
            'cabecalhos' => ['Content-Type' => 'application/json'],
            'corpo' => json_encode(['status' => 'ok', 'versao' => $versao], JSON_THROW_ON_ERROR),
        ],
        default => [
            'status' => 404,
            'cabecalhos' => ['Content-Type' => 'text/plain; charset=utf-8'],
            'corpo' => 'Pagina nao encontrada',
        ],
    };
}
