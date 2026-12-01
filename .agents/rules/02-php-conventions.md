---
trigger: always_on
---

# Convenções PHP

- Siga PSR-12 para estilo de código e PSR-4 para autoload, respeitando as configurações reais do `composer.json`.
- Use `declare(strict_types=1);` em arquivos PHP novos, salvo incompatibilidade justificada e aprovada.
- Use namespaces coerentes com a estrutura e o mapeamento PSR-4.
- Use nomes claros: classes em PascalCase, métodos e propriedades em camelCase, constantes em UPPER_SNAKE_CASE.
- Declare tipos de parâmetros, propriedades e retornos sempre que possível.
- Prefira `final` quando a extensão da classe não fizer parte do contrato; não impeça herança de `Model` e `Controller` base.
- Use exceções específicas e mensagens úteis; não silencie erros.
- Evite `mixed`, arrays sem forma definida e parâmetros opcionais ambíguos quando tipos ou objetos de valor forem mais claros.
- Não use recursos incompatíveis com a versão mínima de PHP declarada no projeto.
- Não introduza sintaxe ou APIs de versão mais recente sem confirmar a versão-alvo.
