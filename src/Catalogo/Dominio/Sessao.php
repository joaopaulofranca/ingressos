<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

use DateTimeImmutable;

class Sessao
{
    public function __construct(
        public int $id,
        public DateTimeImmutable $inicio,
        public Local $local,
        public StatusDaSessao $status,
        public array $setores,
    ) {

    }

}
