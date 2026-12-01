---
name: query-builder
description: Build a custom fluent SQL Query Builder for MySQL with safe parameter binding, composable clauses, and Model hydration.
---

# Skill: Query Builder

## Objetivo
Criar um Query Builder próprio com interface fluente e integração com PDO e Models.

## API desejada
```php
Order::query()
    ->select(['id', 'number', 'status'])
    ->where('status', 'pending')
    ->orderBy('created_at', 'desc')
    ->limit(20)
    ->get();
```

Métodos a considerar:
- `select()`
- `where()`
- `orWhere()`
- `whereIn()`
- `whereNull()`
- `orderBy()`
- `limit()`
- `offset()`
- `first()`
- `get()`
- `count()`
- `exists()`
- `paginate()`

## Requisitos
- Interface fluente com comportamento encadeável.
- Separar construção da consulta de sua execução.
- Usar placeholders para todos os valores.
- Suportar agrupamento lógico de condições quando aprovado.
- Definir tratamento de operadores permitidos por allowlist.
- Validar tabela, colunas e direções de ordenação.
- Suportar consultas de leitura e integração com operações do Model.
- Hidratar resultados em instâncias do Model associado.
- Definir comportamento para resultado vazio, `first()` e agregações.
- Evitar estado residual inesperado entre execuções ou clones de query.

## Segurança
Placeholders protegem valores, não identificadores. Tabelas, colunas, aliases e direções devem ser validados contra regras/allowlists. Nunca interpolar diretamente valores externos no SQL.

## Processo
Inspecione camada PDO e Model. Proponha classes e contratos, apresente diff e aguarde aprovação. Não crie nem execute testes.

## Critérios de aceite
Cláusulas aprovadas compõem SQL previsível, valores são parametrizados, resultados são hidratados corretamente e o builder não mistura responsabilidades de conexão ou apresentação.
