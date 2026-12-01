---
name: frontend-vite
description: Integrate Vite with the PHP framework, including dev-server detection, HMR, production manifest resolution, and a template-facing asset helper.
---

# Skill: Vite Integration

## Objetivo
Integrar Vite ao framework para desenvolvimento com HMR e build de produção.

## Requisitos
- Configurar entradas CSS e JavaScript.
- Suportar `npm run dev`.
- Suportar `npm run build`.
- No desenvolvimento, detectar o servidor Vite e gerar as referências adequadas para HMR.
- Em produção, ler o manifest gerado pelo build e produzir referências aos arquivos compilados.
- Criar classe/helper específico para uso no layout master Plates.
- Não espalhar lógica de detecção do Vite nos templates.
- Tratar ausência do servidor e ausência do manifest com mensagens de erro úteis e seguras.
- Configurar paths e base URL de forma consistente.

## Classe de assets
A classe deverá:
- Identificar o ambiente.
- Verificar o indicador/arquivo de servidor de desenvolvimento conforme mecanismo documentado do Vite.
- Resolver entradas no manifest em produção.
- Gerar tags CSS/JS corretas.
- Evitar URLs ou caminhos hardcoded específicos de uma máquina.

## Frontend
A integração deve contemplar Alpine.js e Tailwind CSS através das entradas do Vite, sem duplicar carregamentos.

## Processo
Confirme versões atuais e documentação oficial do Vite. Inspecione `package.json` e configuração existente. Apresente diff e aguarde aprovação. Não crie nem execute testes.

## Critérios de aceite
HMR funciona no modo de desenvolvimento e assets do manifest são resolvidos no modo de produção; Plates chama uma única API consistente.
