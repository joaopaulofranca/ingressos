<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use DateTimeImmutable;
use Ingressos\Catalogo\Dominio\StatusDaSessao;

class SessaoResumida
{
    public function __construct(
        public int $id,
        public DateTimeImmutable $inicio,
        public string $nomeDoLocal,
        public string $cidade,
        public StatusDaSessao $status,
        public array $setores,
    ) {
    }
}
