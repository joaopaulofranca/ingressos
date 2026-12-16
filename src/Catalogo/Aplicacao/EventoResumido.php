<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

class EventoResumido
{
    public function __construct(
        public int $id,
        public string $nome,
        public string $descricao,
        public int $quantidadeDeSessoes,
    ) {
    }
}
