<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\EventoNaoEncontrado;
use Ingressos\Catalogo\Dominio\Eventos;

readonly class MostrarEvento
{
    public function __construct(
        private Eventos $eventos,
    ) {
    }

    public function executar(int $id)
    {
    }
}
