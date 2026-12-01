---
name: eloquent-models
description: Design the framework's base Model, CRUD operations, model metadata, safe mass assignment, and hydration of database rows into model instances.
---

# Skill: Models and ORM Base

## Objetivo
Implementar uma classe base `Model` própria, inspirada em padrões de Active Record sem copiar código de outro ORM.

## Requisitos
- Models da aplicação estendem a classe base `Model`.
- Permitir definir tabela, chave primária e timestamps.
- Definir atributos, casts e proteção de mass assignment de forma explícita e segura.
- Disponibilizar operações CRUD.
- Integrar com Query Builder e conexão PDO.
- Hidratar cada linha retornada como instância da classe concreta do Model.
- Distinguir criação de atualização e controlar estado de persistência.
- Tratar chave primária e valores gerados pelo banco.
- Permitir conversão controlada para array/JSON, sem expor atributos protegidos.

## API a definir
Exemplos ilustrativos:
```php
$order = Order::query()->where('number', $number)->first();
$order->status = 'paid';
$order->save();

Order::create([
    'customer_id' => $customerId,
    'status' => 'pending',
]);
```

A API final deve ser proposta considerando consistência, segurança e o Query Builder existente.

## Segurança
- Nunca permitir mass assignment irrestrito por padrão.
- Validar identificadores SQL.
- Parametrizar valores.
- Não confundir validação de dados com proteção de mass assignment.
- Não permitir que atributos controlados pelo usuário sobrescrevam chave primária ou campos internos sem autorização explícita.

## Processo
Inspecione o Query Builder e PDO existentes. Apresente diffs e aguarde aprovação. Não crie nem execute testes.

## Critérios de aceite
CRUD funcional, hidratação em instâncias do Model concreto, proteção de atributos, integração com PDO/Query Builder e documentação dos contratos.
