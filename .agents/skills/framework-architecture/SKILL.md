---
name: framework-architecture
description: Define and evolve the core architecture, bootstrap process, Application lifecycle, directory boundaries, and integration contracts of this custom PHP MVC framework.
---

# Skill: Framework Architecture

## Objetivo
Projetar e implementar a arquitetura central do framework MVC próprio em PHP puro, mantendo responsabilidades separadas e componentes integráveis.

## Contexto obrigatório
- O Front Controller é `public/index.php` e carrega `vendor/autoload.php`.
- A classe `Application` coordena o bootstrap e o ciclo de vida.
- Composer fornece autoload e dependências.
- O framework implementa seus componentes centrais; não usa outro framework PHP como base.
- Respeite todas as Rules em `.agents/rules/` e `AGENTS.md`.

## Responsabilidades arquiteturais
- Definir limites claros entre aplicação, HTTP, roteamento, sessão, templates, container, banco, ORM, paginação e suporte.
- Definir contratos e pontos de integração entre componentes.
- Evitar que `Application` se transforme em uma classe monolítica.
- Manter configuração e inicialização separadas da lógica de negócio.
- Preservar compatibilidade com a versão mínima de PHP e com as dependências instaladas.

## Processo de trabalho
1. Inspecione a estrutura, `composer.json`, namespaces, autoload e arquivos existentes.
2. Identifique componentes já implementados e seus contratos.
3. Proponha a estrutura mínima necessária, justificando cada diretório e classe.
4. Desenhe o fluxo de inicialização: Front Controller → bootstrap/configuração → container → Application → Request/Router → middleware/action → Response.
5. Defina como serviços serão registrados e resolvidos pelo container.
6. Apresente o diff completo e aguarde aprovação antes de alterar arquivos.
7. Implemente apenas o escopo aprovado.
8. Faça inspeção estática/manual autorizada dos arquivos e documente o fluxo real. Não crie nem execute testes.

## Application
A `Application` deve coordenar inicialização, registro de serviços, carregamento de rotas e despacho da requisição. Delegue trabalho a objetos especializados. Não deve conter SQL, renderização detalhada de templates ou regras internas do roteador.

## Critérios de aceite
- Há um ponto de entrada claro.
- O bootstrap tem ordem de execução explícita.
- Cada componente tem responsabilidade e contrato definidos.
- Não há dependências circulares desnecessárias.
- A aplicação consegue integrar os componentes aprovados.
- A documentação corresponde à implementação real.
- A conclusão só pode ser declarada 100% quando todos os critérios aprovados estiverem atendidos.
