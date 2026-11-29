# Diário de travamentos

## Travamentos

- Conflito na função decidir entre INGRESSOS-0005 e INGRESSOS-0006

    Data: 2026-11-29
    Branch: INGRESSOS-0005
    O que eu estava fazendo: Refatorando o código (parse_url, leitura do caminho em decidir e remoção da opção de teste) das branches INGRESSOS-0005 e INGRESSOS-0006 (mesclada na master pelo PR #5).
    Versões: Conflito na função decidir: a versão associada à INGRESSOS-0005 mantinha uma rota de teste e passava o caminho da requisição diretamente no parâmetro, enquanto o outro branch INGRESSOS-0006 removia a opção de teste desnecessária e atribuia o caminho da requisição a uma variável (caminho).
    Decisão: Manter a abordagem da INGRESSOS-0006 pois deixa a função decidir mais enxuta, removendo a opção de teste e padronizando a leitura do caminho via variável.