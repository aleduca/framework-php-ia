---
name: environment-config
description: Configure application environment loading with vlucas/phpdotenv, centralized configuration access, and synchronized .env.example documentation.
---

# Skill: Environment Configuration

## Objetivo
Implementar carregamento e acesso centralizado às configurações de ambiente.

## Requisitos
- Utilizar `vlucas/phpdotenv`.
- Carregar `.env` no bootstrap antes de inicializar serviços que dependem de configuração.
- Definir um ponto central para ler e validar configurações.
- Distinguir configuração obrigatória, opcional e valores padrão.
- Converter tipos explicitamente: booleanos, inteiros, listas e strings.
- Não espalhar leitura de variáveis de ambiente por todas as classes.
- Fornecer mensagens claras quando configuração obrigatória estiver ausente ou inválida.

## Arquivos
- `.env`: valores locais e secretos, nunca sobrescrever automaticamente.
- `.env.example`: nomes de todas as variáveis necessárias, sem valores.
- Qualquer variável nova proposta para `.env` deve aparecer também em `.env.example`.

## Segurança
- Nunca imprimir valores secretos.
- Não versionar credenciais.
- Não usar valores de produção em exemplos.
- Não assumir que string `"false"` equivale a boolean false sem conversão explícita.

## Processo e aceite
Inspecione arquivos existentes; apresente diff; aguarde aprovação. Aceite exige carregamento no momento correto, configuração centralizada e sincronização do `.env.example`. Não crie nem execute testes.
