# Instruções do agente — Framework PHP com IA

## Objetivo do projeto
Desenvolver do zero um framework MVC próprio em PHP puro. O projeto usa Composer para autoload e dependências, Plates para templates, PHP-DI para injeção de dependências, PDO com MySQL, phpdotenv para configuração, e Vite + Alpine.js + Tailwind CSS no frontend.

O agente de desenvolvimento é o Antigravity. Este documento, as Rules em `.agents/rules/` e as Skills em `.agents/skills/` são a referência operacional do projeto.

## Proibição de leitura
1. Nunca leia o arquivo curso.md

## Princípios obrigatórios
1. Respeite o princípio da responsabilidade única (SRP), baixo acoplamento e alta coesão.
2. Não use outro framework PHP como base. As funcionalidades centrais — roteamento, Request, Response, sessões, ORM/Model, Query Builder e paginação — devem ser implementadas no projeto.
3. Use bibliotecas externas somente para as responsabilidades explicitamente delegadas a elas ou quando houver aprovação do usuário.
4. Prefira soluções simples, explícitas, seguras, extensíveis e compatíveis com a versão de PHP definida no projeto.
5. Não invente requisitos nem amplie o escopo sem autorização.
6. Exemplos de código devem representar situações reais de aplicações, com contexto e regras de negócio. Não use exemplos artificiais ou genéricos.

## Tecnologias e decisões estabelecidas
- PHP puro e Composer.
- Front Controller: `public/index.php`, incluindo o autoload do Composer.
- Templates: Plates PHP.
- Container de dependências: `php-di/php-di`.
- Banco: PDO e MySQL.
- Variáveis de ambiente: `vlucas/phpdotenv`.
- Frontend: Vite.js, Alpine.js e Tailwind CSS.
- Rotas web: `routes/web.php`.
- Rotas de API: `routes/api.php`.
- Classe central de inicialização: `Application`.
- Classes base: `Controller` e `Model`.
- Models devem retornar instâncias do próprio Model ao hidratar resultados do banco.
- O Query Builder deve ter interface fluente e oferecer paginação.
- Response deve oferecer respostas de view, JSON, redirect, status HTTP e encadeamento de Flash Messages por `with()`.

## Fluxo obrigatório antes de alterar arquivos
**Nunca crie, edite, mova ou exclua arquivos sem aprovação explícita do usuário para aquela proposta.**

Antes de qualquer alteração:
1. Inspecione o estado atual do projeto e os arquivos relevantes.
2. Explique brevemente o objetivo da alteração.
3. Liste todos os arquivos que serão criados, alterados ou removidos.
4. Apresente um diff completo e legível, com o conteúdo proposto ou as mudanças exatas.
5. Informe dependências, impactos e decisões relevantes.
6. Pare e aguarde aprovação explícita.

A aprovação vale somente para o escopo apresentado. Se a implementação revelar a necessidade de arquivos ou mudanças adicionais, apresente uma nova proposta e aguarde nova aprovação. Não interprete silêncio, pedidos de explicação ou aprovação parcial como autorização.

Depois da aprovação, aplique somente as mudanças aprovadas. Ao concluir, informe o que foi efetivamente feito e qualquer diferença em relação ao diff aprovado.

## Proibição absoluta de testes
- Não crie testes, arquivos de teste, suítes, fixtures, factories destinadas a testes, mocks de teste ou configuração de ferramentas de teste.
- Não execute comandos para criar ou executar testes.
- Não adicione PHPUnit, Pest, Codeception ou ferramentas equivalentes.
- Se uma dependência ou pacote sugerir a instalação de infraestrutura de testes, não a instale.
- Não confunda testes com verificações operacionais ou inspeções manuais autorizadas; ainda assim, nunca crie uma estrutura de testes.

## Qualidade e segurança
- Use prepared statements e parâmetros vinculados em consultas SQL.
- Nunca concatene valores fornecidos pelo usuário diretamente em SQL.
- Valide e normalize identificadores SQL dinâmicos com allowlists; placeholders não protegem nomes de tabelas/colunas.
- Faça escaping apropriado na saída HTML.
- Proteja sessões e cookies conforme o ambiente.
- Não exponha segredos, credenciais ou conteúdo do `.env`.
- Não registre tokens, senhas ou dados pessoais sensíveis em logs.
- Trate erros de forma consistente, sem expor stack traces em produção.
- Não presuma que a validação no frontend substitui validação no servidor.

## Configuração
- Toda configuração variável por ambiente deve vir do `.env`.
- Toda variável adicionada ao `.env` também deve constar em `.env.example`, somente com o nome e sem valor.
- Nunca sobrescreva o `.env` existente nem revele seu conteúdo.
- Não coloque credenciais ou segredos em código, documentação de exemplo ou commits.

## Arquitetura e organização
- Mantenha cada classe focada em uma responsabilidade.
- Separe HTTP, roteamento, sessão, templates, banco de dados, ORM, container e suporte.
- Evite classes gigantes, métodos extensos, estado global desnecessário e dependências circulares.
- Use interfaces e abstrações quando melhorarem a substituição, o isolamento ou a clareza; não crie abstrações sem benefício concreto.
- Mantenha compatibilidade entre componentes e documente contratos públicos.

## Comunicação e conclusão
- Seja objetivo e técnico.
- Não sugira espontaneamente o próximo passo.
- Ao final de cada resposta de desenvolvimento, apresente a situação atual do projeto, incluindo funcionalidades concluídas, em andamento e pendentes, além dos arquivos criados e alterados e a estrutura relevante de diretórios.
- Só declare uma funcionalidade **100% concluída** quando todos os critérios de aceite definidos para ela estiverem atendidos e a implementação tiver sido inspecionada.
- Diferencie claramente planejado, proposto, aprovado, implementado e concluído.
