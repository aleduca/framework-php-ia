---
name: session-flash
description: Implement session lifecycle and one-request flash messages, integrated with Response::with() and Plates templates.
---

# Skill: Session and Flash Messages

## Objetivo
Criar gerenciamento de sessão e mensagens temporárias para redirecionamentos e feedback ao usuário.

## Requisitos de sessão
- Iniciar sessão em ponto controlado do ciclo HTTP.
- Evitar iniciar ou modificar sessão depois do envio de headers.
- Oferecer armazenamento, leitura, existência e remoção de valores.
- Definir política de cookies e parâmetros de segurança por ambiente.
- Regenerar identificador quando apropriado em fluxos de autenticação, se esse recurso fizer parte do escopo aprovado.

## Flash Messages
Categorias desejadas:
- `success`
- `error`
- `warning`
- `info`

API desejada:
```php
return Response::redirect('/orders')
    ->with('success', 'Pedido criado com sucesso!');
```

## Integração
- `Response::with()` deve delegar o armazenamento ao serviço de sessão/flash, não implementar persistência por conta própria.
- Mensagens devem sobreviver ao redirect e estar disponíveis na requisição seguinte.
- Definir consumo único e comportamento de múltiplas mensagens.
- Plates deve conseguir ler as mensagens por API clara.
- Não apagar mensagens antes de a view ter oportunidade de consumi-las.

## Segurança
- Escapar mensagens ao renderizá-las em HTML.
- Não armazenar segredos ou dados sensíveis em flash.
- Configurar cookies com HttpOnly, SameSite e Secure conforme ambiente e HTTPS.

## Processo e aceite
Apresente diff e aguarde aprovação. Aceite exige ciclo de vida correto, integração com Response e Plates, e consumo único. Não crie nem execute testes.
