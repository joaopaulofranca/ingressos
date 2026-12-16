<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Infraestrutura\Http;

use Ingressos\Catalogo\Aplicacao\ListarEventos;
use Ingressos\Compartilhado\Infraestrutura\Resposta;

class PaginaDeEventos
{
    public function __construct(
        private ListarEventos $listarEventos,
    ) {
    }

}
