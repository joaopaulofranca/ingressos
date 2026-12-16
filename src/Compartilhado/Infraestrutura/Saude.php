<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final class Saude
{
    public function __construct(
        private readonly string $versao,
    ) {
    }
    
    public function __invoke(array $parametros = []): Resposta
    {
        return new Resposta(
            200,
            json_encode(['status' => 'ok', 'versao' => $this->versao], JSON_THROW_ON_ERROR),
            ['Content-Type' => 'application/json'],
        );
    }
}
