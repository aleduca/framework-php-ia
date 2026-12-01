---
trigger: always_on
---

# Proibição absoluta de testes

O usuário proibiu a criação e execução de testes em qualquer hipótese.

- Não crie testes unitários, de integração, funcionais, de aceitação, end-to-end ou testes manuais automatizados.
- Não crie diretórios `tests/`, arquivos `*Test.php`, `*Spec.php`, fixtures, factories ou mocks destinados a testes.
- Não instale nem configure PHPUnit, Pest, Codeception, Behat ou ferramentas semelhantes.
- Não execute comandos como `test`, `phpunit`, `pest` ou equivalentes.
- Não adicione scripts de teste ao `composer.json` ou `package.json`.
- Não inclua testes como critério de conclusão.
- Se o repositório já contiver arquivos de teste, não os execute nem os altere sem autorização específica.
- Não tente contornar esta regra chamando testes de "checks", "specs" ou "validações automatizadas".
