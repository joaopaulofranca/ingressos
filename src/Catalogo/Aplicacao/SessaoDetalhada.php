<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

class SessaoDetalhada
{
    public function __construct(
        public int $idDoEvento,
        public string $nomeDoEvento,
        public SessaoResumida $sessao,
    ) {
    }
}
