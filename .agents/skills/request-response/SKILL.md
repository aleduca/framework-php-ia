---
name: request-response
description: Implement the HTTP Request and Response abstractions, input access, headers, status codes, views, JSON, redirects, and response emission.
---

# Skill: Request and Response

## Objetivo
Criar objetos HTTP explícitos e previsíveis para representar a requisição recebida e a resposta enviada.

## Request
Deve encapsular:
- Método HTTP e URI.
- Query string e parâmetros de formulário.
- Corpo JSON, quando aplicável.
- Headers e informações relevantes do servidor.
- Parâmetros dinâmicos da rota, fornecidos pelo roteador.

API desejada, sujeita a contrato consistente:
```php
$request->input('email');
$request->all();
$request->has('email');
$request->only(['email', 'name']);
$request->except(['password']);
```

Defina precedência entre body, query e route params sem ambiguidade. Considere métodos HTTP com corpo, uploads e tipos de conteúdo. Não confie apenas em `$_POST` para todos os métodos; trate parsing de JSON e outros formatos explicitamente.

## Response
Deve oferecer respostas para:
- View HTML via Plates.
- JSON.
- Redirect.
- Texto/HTML direto quando necessário.
- Status HTTP e headers.
- Downloads, se aprovados no escopo.

Exemplo conceitual:
```php
return Response::redirect('/orders')
    ->with('success', 'Pedido criado com sucesso!');
```

## Responsabilidades
- Separar construção da resposta de sua emissão.
- Evitar enviar headers ou corpo antes da hora.
- Impedir emissão duplicada.
- Definir como status e headers são preservados em redirects, JSON e views.
- Integrar `with()` ao armazenamento flash de sessão sem acoplar Response à implementação interna da sessão.
- Garantir serialização JSON correta e content type apropriado.
- Tratar erros de forma consistente.

## Segurança
- Validar headers e impedir CRLF/header injection.
- Definir status HTTP válidos.
- Não incluir dados sensíveis em respostas de erro.
- Escapar conteúdo HTML no mecanismo de template, não de forma indiscriminada em JSON.
- Tratar redirect externo conforme política explícita para evitar open redirects.

## Processo e aceite
Inspecione contratos e dependências; proponha diffs; aguarde aprovação. A conclusão exige API coerente, integração com Router, Plates e Session, e emissão correta de status/headers/corpo. Não crie nem execute testes.
