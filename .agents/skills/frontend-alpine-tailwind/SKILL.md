---
name: frontend-alpine-tailwind
description: Organize Alpine.js and Tailwind CSS in the framework's Vite-powered frontend and integrate them cleanly with Plates views.
---

# Skill: Alpine.js and Tailwind CSS

## Objetivo
Organizar interatividade e estilos do frontend usando Alpine.js e Tailwind CSS, compilados pelo Vite.

## Alpine.js
- Carregar Alpine.js pela entrada JavaScript do Vite.
- Inicializar uma única vez.
- Organizar componentes e comportamentos reutilizáveis em módulos quando necessário.
- Evitar espalhar scripts inline extensos nos templates.
- Usar atributos Alpine com nomes claros e estado mínimo.
- Não usar Alpine como substituto de validação, autorização ou regras de negócio no servidor.

## Tailwind CSS
- Carregar CSS pela entrada do Vite.
- Configurar o Tailwind conforme a versão instalada e sua documentação oficial.
- Garantir que caminhos de templates Plates sejam incluídos na detecção de classes.
- Evitar classes dinâmicas construídas de forma que o scanner não consiga detectar; use mapas explícitos de classes quando necessário.
- Manter estilos customizados organizados e evitar CSS duplicado.

## Integração com Plates/Vite
- Views não devem codificar manualmente URLs de assets.
- Usar a classe/helper de assets aprovada para incluir CSS e JavaScript.
- Layout master deve centralizar a inclusão das entradas.

## Exemplos
Use casos reais como dropdown de ações de pedido, modal de confirmação de cancelamento, filtros de catálogo e feedback de formulário.

## Processo e aceite
Inspecione versões e configuração do projeto. Apresente diff e aguarde aprovação. Não crie nem execute testes.
