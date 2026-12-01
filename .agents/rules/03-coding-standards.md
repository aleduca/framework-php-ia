---
trigger: always_on
---

# Padrões de implementação

- Escreva código legível, previsível e consistente com o restante do repositório.
- Métodos devem fazer uma coisa e ter tamanho razoável.
- Evite duplicação; extraia comportamento comum somente quando houver uma abstração clara.
- Não esconda efeitos colaterais em métodos com nomes que pareçam apenas consultar dados.
- Não use helpers como depósito de lógica de negócio.
- Documente contratos públicos, parâmetros não óbvios, efeitos colaterais e decisões relevantes.
- Trate entradas externas como não confiáveis.
- Valide limites e tipos na fronteira do sistema.
- Não retorne arrays quando o contrato aprovado exigir objetos Model.
- Não altere formatação ou arquivos fora do escopo aprovado.
- Não adicione dependências, scripts, comandos ou arquivos de configuração sem apresentá-los no diff e obter aprovação.
