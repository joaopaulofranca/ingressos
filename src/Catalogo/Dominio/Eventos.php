<?php

declare(strict_types=1);

namespace Ingressos\Catalogo\Dominio;

interface Eventos
{
    public function todos(): array;
    public function comId(int $id): ?Evento;
    public function comSessao(int $idDaSessao): ?Evento;
}
