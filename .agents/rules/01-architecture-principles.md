---
trigger: always_on
---

# Princípios de arquitetura

- O projeto é um framework MVC próprio, desenvolvido do zero em PHP puro.
- Aplique SRP: cada classe, método e módulo deve ter uma responsabilidade clara.
- Prefira baixo acoplamento, alta coesão e dependências explícitas.
- Separe responsabilidades de HTTP, roteamento, aplicação, sessão, templates, banco, ORM, paginação e suporte.
- A classe `Application` coordena a inicialização e o ciclo de vida; não deve absorver a lógica interna de todos os componentes.
- Use interfaces quando houver necessidade real de substituição, desacoplamento ou contrato estável.
- Evite abstrações prematuras, classes utilitárias gigantes, estado global e dependências circulares.
- Preserve os contratos públicos já aprovados. Mudanças incompatíveis exigem proposta e aprovação.
- Não use um framework PHP existente como fundação nem delegue a ele os componentes centrais do projeto.
- Antes de criar um novo componente, verifique se a responsabilidade já existe em outro lugar.
