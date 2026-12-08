<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Dominio;

class Setor
{
    public function __construct(
        public int $id,
        public string $nome,
        public int $precoBaseEmCentavos,
        public int $capacidade,
    ) {

    }
}
