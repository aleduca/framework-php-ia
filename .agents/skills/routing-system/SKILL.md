---
name: routing-system
description: Design and implement the framework's own HTTP router, fluent route definitions, dynamic parameters, named routes, groups, middleware pipeline, and web/api route files.
---

# Skill: Routing System

## Objetivo
Implementar do zero um roteador HTTP com API fluente, parâmetros dinâmicos, nomes, grupos e middlewares.

## API desejada
```php
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
```

Aceitar também Closures como action. Definir suporte aos verbos GET, POST, PUT, PATCH e DELETE; outros métodos somente mediante decisão aprovada.

## Requisitos
- Registrar e localizar rotas por método HTTP e URI.
- Extrair parâmetros dinâmicos como `{id}` e encaminhá-los à action.
- Definir regras seguras para nomes e restrições de parâmetros.
- Nomear rotas e gerar URLs por nome, substituindo parâmetros obrigatórios.
- Permitir parâmetros opcionais somente com sintaxe e comportamento documentados.
- Suportar grupos com prefixo, namespace/configuração se aprovada, e middlewares herdados.
- Suportar middleware individual.
- Carregar `routes/web.php` e `routes/api.php`.
- Tratar rota não encontrada e método não permitido com respostas HTTP apropriadas.
- Evitar colisões de rotas e nomes e definir comportamento determinístico.

## Pipeline
O roteador deve identificar a rota, preparar parâmetros, executar a cadeia de middlewares e invocar a action. O pipeline deve permitir que middleware interrompa a execução retornando uma Response. Não misture parsing de URI, matching, resolução de controller e emissão HTTP em uma única classe.

## Segurança e robustez
- Normalize URI e método de forma consistente.
- Não avalie strings de rota como código PHP.
- Não permita que parâmetros da URL alterem nomes de classes ou arquivos sem validação.
- Preserve a ordem documentada dos middlewares.
- Diferencie 404 de 405.
- Faça escaping quando os valores forem renderizados; o roteador não deve renderizar conteúdo.

## Processo
Inspecione o código e os contratos atuais; apresente arquivos e diff completo; aguarde aprovação; implemente somente o escopo autorizado. Não crie nem execute testes.

## Critérios de aceite
- Rotas estáticas e dinâmicas são resolvidas corretamente.
- Controllers e Closures são aceitos.
- Nomes e geração de URL funcionam conforme contrato.
- Grupos e middlewares individuais/herdados funcionam.
- Arquivos web e API são carregados.
- Erros 404/405 são diferenciados.
- A funcionalidade só é 100% concluída quando todos esses itens aprovados estiverem implementados.
