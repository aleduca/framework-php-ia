---
trigger: always_on
---

# Fluxo obrigatório de aprovação e diffs

Nenhuma alteração pode ocorrer antes da aprovação explícita do usuário.

Antes de criar, editar, mover, renomear ou excluir arquivos:
1. Inspecione os arquivos e o estado atual relevantes, sem modificá-los.
2. Explique o objetivo e o escopo.
3. Liste os caminhos exatos de todos os arquivos afetados.
4. Apresente o diff completo proposto. Para arquivos novos, mostre o conteúdo integral; para existentes, mostre as linhas alteradas em contexto suficiente.
5. Informe dependências, impactos, riscos e eventuais decisões em aberto.
6. Aguarde aprovação explícita.

- A aprovação cobre somente os arquivos e o conteúdo apresentados.
- Se surgir necessidade não prevista, interrompa e apresente novo diff.
- Não faça alterações "pequenas", correções incidentais, formatação global ou atualizações automáticas fora do escopo.
- Não interprete uma pergunta, silêncio ou pedido de explicação como aprovação.
- Depois da aprovação, aplique exatamente o escopo aprovado.
- Se o estado do arquivo tiver mudado desde a proposta, reconcilie e apresente diff atualizado antes de prosseguir.
