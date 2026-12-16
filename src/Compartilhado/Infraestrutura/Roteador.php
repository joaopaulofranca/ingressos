<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

class Roteador
{
    private array $rotas = [];

    public function criarRota(string $metodo, string $caminho, callable $handler): void
    {
        $this->rotas[] = [
            'metodo' => $metodo,
            'caminho' => $caminho,
            'handler' => $handler,
        ];
    }

    public function despachar(string $metodo, string $rotaUrl): Resposta
    {
        $rotaUrl = explode('?', $rotaUrl)[0];

        $metodosPermitidos = [];

        foreach ($this->rotas as $rota) {
            $parametros = $this->verificarRota($rota['caminho'], $rotaUrl);

            if ($parametros === null) {
                continue;
            }

            if ($rota['metodo'] === $metodo) {
                return $rota['handler']($parametros);
            }

            $metodosPermitidos[] = $rota['metodo'];
        }

        if ($metodosPermitidos !== []) {
            return new Resposta(405, 'Metodo nao permitido', [
                'Content-Type' => 'text/plain; charset=utf-8',
                'Allow' => implode(', ', array_unique($metodosPermitidos)),
            ]);
        }

        return new Resposta(404, 'Pagina nao encontrada', ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    private function verificarRota(string $rotaCadastrada, string $rotaUrl): ?array
    {
        // "/eventos/{id}" fica ['eventos', '{id}']
        $parteRotaCadastrada = explode('/', trim($rotaCadastrada, '/'));

        // "/eventos/42" fica ['eventos', '42']
        $partesDaRotaUrl = explode('/', trim($rotaUrl, '/'));

        $parametros = [];

        foreach ($parteRotaCadastrada as $key => $parte) {

            if ($this->isParametro($parte)) {
                $parametroLimpo = trim($parte, '{}');

                if ($parametroLimpo === 'id' && !ctype_digit($partesDaRotaUrl[$key])) {
                    return null;
                }

                $parametros[$parametroLimpo] = rawurldecode($partesDaRotaUrl[$key]);

                continue;
            }

            if ($parte !== $partesDaRotaUrl[$key]) {
                return null;
            }
        }

        return $parametros;
    }

    private function isParametro(string $parte): bool
    {
        return str_starts_with($parte, '{');
    }
}
