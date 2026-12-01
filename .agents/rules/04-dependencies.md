---
trigger: always_on
---

# Gerenciamento de dependências

Dependências aprovadas:
- `league/plates` / Plates PHP para templates, conforme pacote e versão confirmados no projeto.
- `php-di/php-di` para injeção de dependências.
- `vlucas/phpdotenv` para variáveis de ambiente.
- Composer para autoload e gerenciamento de pacotes.
- PDO nativo para MySQL.

Regras:
- Não substitua a implementação própria de roteamento, Request/Response, sessão, Model, Query Builder ou paginação por um framework ou ORM pronto.
- Não instale pacotes adicionais sem apresentar justificativa, impacto, licença, compatibilidade e diff dos arquivos afetados.
- Verifique a versão e a documentação oficial do pacote antes de usar APIs específicas.
- Não invente métodos, classes ou opções de bibliotecas.
- Não adicione ferramentas ou dependências de testes.
- Preserve o lockfile e não atualize dependências incidentalmente.
