<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

class Resposta
{
    public function __construct(
        public int $status,
        public string $corpo,
        public array $cabecalhos = [],
    ) {
    }
}
