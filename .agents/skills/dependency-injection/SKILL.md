---
name: dependency-injection
description: Integrate PHP-DI as the framework dependency container and define safe, consistent resolution and injection across application services and controllers.
---

# Skill: Dependency Injection

## Objetivo
Integrar `php-di/php-di` para resolver dependências sem espalhar instanciação manual ou acoplamento.

## Requisitos
- Utilizar o pacote `php-di/php-di`.
- Criar um ponto de composição do container no bootstrap/Application.
- Registrar definições explícitas para serviços que exigem configuração.
- Permitir injeção em construtores e resolução de Controllers/actions conforme APIs reais do PHP-DI.
- Compartilhar serviços cuja natureza seja singleton somente quando isso for intencional.
- Evitar resolver serviços diretamente em qualquer classe de domínio sem necessidade.

## Integração
- Definir como Router solicita a resolução de Controllers.
- Definir como Request, Response, sessão, Plates e conexão PDO são disponibilizados.
- Evitar dependência circular entre Application, Container e serviços.
- Não usar reflection própria para duplicar capacidades já oferecidas pelo pacote sem justificativa.

## Cuidados
- Consulte a documentação da versão instalada; não invente métodos.
- Não exponha o container globalmente como service locator universal.
- Não registre objetos mutáveis como singleton sem avaliar o ciclo de vida por requisição.
- Falhas de resolução devem gerar erros claros e seguros.

## Processo
Inspecione `composer.json` e versões; apresente diffs e aguarde aprovação antes de alterar. Não crie nem execute testes.

## Critérios de aceite
O container é inicializado uma vez no ponto correto, serviços configurados são resolvidos, Controllers recebem dependências e o ciclo de vida dos objetos está documentado.
