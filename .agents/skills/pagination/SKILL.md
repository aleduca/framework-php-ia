---
name: pagination
description: Implement pagination integrated with the custom Query Builder, including metadata, navigation URLs, and template-friendly rendering data.
---

# Skill: Pagination

## Objetivo
Oferecer paginação consistente integrada ao Query Builder e utilizável nos Controllers e templates Plates.

## Dados necessários
- Página atual.
- Registros por página.
- Total de registros.
- Total de páginas.
- Registros da página.
- Indicadores de página anterior e próxima.
- URLs ou parâmetros necessários para navegação, conforme contrato definido.

## Integração
- `paginate()` deve executar consulta limitada e consulta de contagem de forma segura.
- Reutilizar filtros e parâmetros da query original na contagem, sem duplicar bindings incorretamente.
- Definir valores padrão e limites máximos de itens por página.
- Tratar página inválida, negativa ou fora do intervalo de maneira documentada.
- Preservar filtros de busca e ordenação ao gerar links.
- Retornar Models hidratados, não arrays associativos crus como resultado padrão.
- Disponibilizar metadados em formato simples para Plates.

## Segurança e desempenho
- Validar parâmetros de paginação.
- Usar prepared statements.
- Evitar carregar todos os registros para paginar em memória.
- Não aceitar `per_page` ilimitado vindo do usuário.

## Processo e aceite
Inspecione o Query Builder; apresente diff e aguarde aprovação. Aceite exige metadados corretos, integração com filtros, limites e dados em instâncias de Model. Não crie nem execute testes.
