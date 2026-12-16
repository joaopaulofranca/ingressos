<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

final class PaginaInicial
{
    public function __invoke(array $parametros = []): Resposta
    {
        return new Resposta(200, 'Ingressos', ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
