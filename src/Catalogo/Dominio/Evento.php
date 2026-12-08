<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

class Evento
{
    public function __construct(
        public int $id,
        public string $nome,
        public string $descricao,
        public array $sessoes,
    ) {

    }

}
