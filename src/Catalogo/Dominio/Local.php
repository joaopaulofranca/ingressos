<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

class Local
{
    public function __construct(
        public int $id,
        public string $nome,
        public string $cidade,
    ) {

    }
}
