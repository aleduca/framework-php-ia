---
name: database-pdo
description: Implement the MySQL connection layer using native PDO, environment configuration, safe prepared statements, and clear database service boundaries.
---

# Skill: Database PDO and MySQL

## Objetivo
Criar a camada de conexão e execução SQL com PDO e MySQL, separada do ORM e do Query Builder.

## Requisitos
- Criar configuração a partir de variáveis de ambiente.
- Usar `vlucas/phpdotenv` no bootstrap.
- Criar conexão PDO com DSN MySQL.
- Configurar exception mode e fetch behavior de forma explícita.
- Definir charset UTF-8/utf8mb4.
- Centralizar criação e ciclo de vida da conexão.
- Permitir transações com begin/commit/rollback e tratamento seguro de falhas.
- Não armazenar credenciais no código.
- Atualizar `.env.example` sem valores sempre que novas variáveis forem propostas e aprovadas.

## Segurança
- Usar prepared statements e bind de valores.
- Nunca concatenar entrada do usuário em SQL.
- Para nomes dinâmicos de tabelas/colunas/ordenação, usar allowlists; placeholders não parametrizam identificadores.
- Não expor DSN com senha, credenciais ou SQL sensível em mensagens de erro.
- Definir comportamento de conexão em desenvolvimento e produção sem revelar detalhes em produção.

## Separação
A camada PDO executa comandos e gerencia conexão/transações. O Query Builder monta consultas. O Model define comportamento e hidratação. Não misture essas responsabilidades.

## Processo e aceite
Inspecione dependências e configuração; apresente diff; aguarde aprovação. Aceite exige conexão configurável, execução parametrizada, transações e tratamento de erros. Não crie nem execute testes.
