---
name: template-engine
description: Integrate Plates PHP as the framework's view engine, including layouts, template data, extensions, escaping conventions, and rendering through Response.
---

# Skill: Template Engine

## Objetivo
Integrar Plates PHP como mecanismo de templates do framework.

## Requisitos
- Utilizar Plates PHP, sem criar outro template engine.
- Centralizar configuração e criação do Engine.
- Definir diretório de views e convenção de nomes.
- Suportar layouts master, sections, templates aninhados e componentes/elementos reutilizáveis conforme recursos oficiais do Plates.
- Permitir envio de dados às views.
- Integrar renderização ao `Response::view()`.
- Disponibilizar Flash Messages de forma controlada.
- Integrar helper/classe de assets do Vite ao layout master.
- Definir tratamento de view inexistente.

## Segurança
- Usar escaping contextual apropriado para saída HTML.
- Não tratar conteúdo não confiável como HTML seguro.
- Não expor variáveis internas ou segredos nos templates.
- Evitar lógica de negócio complexa nas views; essa lógica pertence a Controllers/serviços.

## Processo
Consultar documentação oficial e versão instalada. Propor diff e aguardar aprovação. Não criar nem executar testes.

## Critérios de aceite
Views são resolvidas pelo Plates, layouts e dados funcionam, Response renderiza corretamente, flash messages e assets podem ser acessados de modo documentado.
