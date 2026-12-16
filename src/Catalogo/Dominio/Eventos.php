<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

interface Eventos
{
    public function buscarTodos(): array;
    public function buscarPorId(int $id): ?Evento;
    public function buscarPorSessao(int $idDaSessao): ?Evento;
}
