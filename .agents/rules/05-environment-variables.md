---
trigger: always_on
---

# Variáveis de ambiente

- Use `vlucas/phpdotenv` para carregar o `.env`.
- Configurações que variam entre desenvolvimento, homologação e produção devem ser obtidas do ambiente, não codificadas diretamente.
- Toda variável nova no `.env` deve ser adicionada também ao `.env.example`, sem valor.
- Nunca copie valores reais, senhas, tokens ou credenciais para `.env.example`.
- Nunca exiba o conteúdo do `.env` em respostas, diffs ou logs; mostre somente nomes de variáveis e valores fictícios quando necessário.
- Não sobrescreva, apague ou regenere o `.env` existente.
- Se o `.env` não existir, proponha sua criação e a do `.env.example` antes de alterar arquivos.
- Centralize o acesso à configuração; evite chamadas dispersas e inconsistentes a `getenv()` por toda a aplicação.
- Defina comportamento claro para variáveis obrigatórias ausentes e valores inválidos.
