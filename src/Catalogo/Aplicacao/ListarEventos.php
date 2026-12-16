<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Aplicacao;

use Ingressos\Catalogo\Dominio\Eventos;

class ListarEventos
{
    public function __construct(
        private Eventos $eventos,
    ) {}

    public function executar(): array
    {
        $resultado = [];

        $todosOsEventos = $this->eventos->buscarTodos();

        foreach ($todosOsEventos as $value) {
            $resultado[] = new EventoResumido(
                $value->id,
                $value->nome,
                $value->descricao,
                count($value->sessoes),
            );
        }

        return $resultado;
    }
}
