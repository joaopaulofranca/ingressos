<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Eventos;
use Ingressos\Catalogo\Dominio\SessaoNaoEncontrada;

readonly class MostrarSessao
{
    public function __construct(
        private Eventos $eventos,
    ) {
    }

    public function executar(int $idDaSessao)
    {
       
    }
}
