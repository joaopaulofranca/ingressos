<?php

declare(strict_types=1);
namespace Ingressos\Catalogo\Dominio;

enum StatusDaSessao: string
{
    case Agendada = 'agendada';
    case AVenda = 'a_venda';
    case Esgotada = 'esgotada';
    case Cancelada = 'cancelada';
    case Encerrada = 'encerrada';

    public function rotulo(): string
    {
        $rotulos = [
            self::Agendada->value => 'Agendada',
            self::AVenda->value => 'À venda',
            self::Esgotada->value => 'Esgotada',
            self::Cancelada->value => 'Cancelada',
            self::Encerrada->value => 'Encerrada',
        ];

        return $rotulos[$this->value];
    }

    public function aceitaVendas(): bool
    {
        return $this === self::AVenda;
    }
}
