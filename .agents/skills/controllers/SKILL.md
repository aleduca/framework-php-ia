---
name: controllers
description: Define the base Controller and implement controller action conventions, dependency injection, request access, and response return contracts.
---

# Skill: Controllers

## Objetivo
Criar uma classe base `Controller` e padronizar Controllers da aplicação.

## Convenção de ações
- `index()`: listar recursos.
- `show()`: exibir um recurso.
- `create()`: exibir formulário de criação.
- `store()`: persistir novo recurso.
- `edit()`: exibir formulário de edição.
- `update()`: atualizar recurso.
- `destroy()`: excluir recurso.

## Requisitos
- Controllers da aplicação estendem `Controller`.
- Actions podem receber Request e dependências por injeção, conforme contrato do container.
- Controllers delegam regras de negócio complexas a serviços quando isso reduzir responsabilidades.
- Controllers não devem montar SQL diretamente.
- Controllers retornam objetos Response ou valores explicitamente aceitos pelo dispatcher.
- Definir como parâmetros dinâmicos da rota chegam à action.
- Padronizar tratamento de recursos inexistentes e respostas HTTP.

## Exemplo contextual
Um `OrderController` pode listar pedidos do usuário autenticado, exibir um pedido autorizado, criar pedido e atualizar seu status. Não basta demonstrar métodos vazios: exemplos devem refletir regras de autorização, validação e persistência plausíveis.

## Processo e aceite
Inspecione Router, Request, Response e Container. Apresente diff e aguarde aprovação. Não crie nem execute testes.
