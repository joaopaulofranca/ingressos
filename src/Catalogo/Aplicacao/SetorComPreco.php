<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

class SetorComPreco
{
    public function __construct(
        public string $nome,
        public int $precoBaseEmCentavos,
    ) {
    }
}
