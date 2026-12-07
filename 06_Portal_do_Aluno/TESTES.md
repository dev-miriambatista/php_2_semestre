# Registro de Testes — Portal do Aluno

**Disciplina:** Tecnologias para Internet  
**Projeto:** Portal do Aluno  
**Tecnologia:** PHP  
**Armazenamento:** Sessões PHP (sem banco de dados)

## Objetivo

Registrar os testes necessários para verificar se o Portal do Aluno atende aos requisitos do desafio.

> **Importante:** os resultados abaixo foram obtidos com a execução real dos cenários (veja "Ambiente de execução" e "Observações finais"). Não marque um teste como aprovado sem executá-lo.

## Ambiente de execução

- PHP: 8.3.6 (CLI, servidor embutido `php -S`)
- Sistema operacional: Ubuntu 24.04.5 LTS (Linux)
- Navegador: não utilizado; requisições feitas com `curl` 8.5.0 (verificação do HTML retornado)
- Data dos testes: 07/12/2026

## Cenários de teste

| Nº | Cenário | Procedimento | Resultado esperado | Resultado obtido / Status |
|---:|---|---|---|---|
| 1 | Primeiro acesso | Abrir `index.php`. | Exibir o nome do Portal do Aluno, mensagem de boas-vindas e links de navegação. Cabeçalho e rodapé devem aparecer corretamente. | Aprovado — HTTP 200; título, boas-vindas, 3 links, cabeçalho e rodapé presentes no HTML. |
| 2 | Nome não informado | Abrir o cadastro, deixar o nome vazio e enviar os demais campos válidos. | Impedir o cadastro, retornar ao formulário e exibir a mensagem "O nome é obrigatório.". | Aprovado — redirecionou para `cadastro.php` com "O nome é obrigatório."; nada foi gravado na sessão. |
| 3 | E-mail inválido | Informar nome e idade válidos, mas usar um e-mail como `mariana.com`. Enviar o formulário. | Impedir o cadastro e exibir a mensagem "Informe um e-mail válido.". | Aprovado — voltou ao formulário com "Informe um e-mail válido.". |
| 4 | Idade inválida | Informar nome e e-mail válidos e idade igual a `0`. Enviar o formulário. | Impedir o cadastro e exibir a mensagem "A idade deve ser um número inteiro maior que zero.". | Aprovado — voltou ao formulário com "A idade deve ser um número inteiro maior que zero.". |
| 5 | Cadastro válido | Informar nome `Ana Souza`, e-mail `ana@senac.br` e idade `22`. Enviar o formulário. | Redirecionar para `resultado.php`, exibir "Cadastro realizado com sucesso!" e apresentar nome, e-mail e idade. | Aprovado — redirecionou para `resultado.php`; exibiu a mensagem de sucesso, nome, e-mail e idade. |
| 6 | Atualização da página | Após um cadastro válido, atualizar a página de resultado. | Manter os dados do aluno visíveis, mas não exibir novamente a mensagem de sucesso. | Aprovado — os dados continuaram visíveis e a mensagem de sucesso não reapareceu. |
| 7 | Encerramento da sessão | Com um aluno cadastrado, clicar em "Encerrar sessão". Depois, acessar a página de resultado novamente. | Redirecionar para a página inicial. Na nova consulta, não apresentar o cadastro anterior como ativo. | Aprovado — redirecionou para `index.php`; `resultado.php` passou a exibir "Nenhum aluno cadastrado nesta sessão.". |
| 8 | Entrada contendo HTML | No campo nome, informar `<h1>Ana</h1>` e completar os demais campos com dados válidos. | Exibir o conteúdo como texto, sem interpretar a marcação como título HTML. | Aprovado — exibido como texto (`&lt;h1&gt;Ana&lt;/h1&gt;`), sem virar título HTML. |
| 9 | Preservação de informações | Informar nome `Ana Souza`, e-mail inválido `ana.com` e idade `22`. Enviar o formulário. | Retornar ao cadastro mantendo nome, e-mail e idade preenchidos, além da mensagem de erro. | Aprovado — voltou ao cadastro com nome, e-mail e idade preenchidos e a mensagem de erro. |

## Verificações complementares

| Nº | Verificação | Resultado esperado | Resultado obtido / Status |
|---:|---|---|---|
| 10 | Acesso direto a `processar_cadastro.php` pelo navegador | Redirecionar para `cadastro.php`, sem tentar processar dados inexistentes. | Aprovado — HTTP 302 para `cadastro.php`, sem corpo de resposta. |
| 11 | Mensagem de erro temporária | Depois de voltar ao formulário e visualizar a mensagem, atualizar a página. A mensagem não deve aparecer novamente. | Aprovado — a mensagem apareceu na primeira carga e não voltou após atualizar. |
| 12 | Dados temporários após recuperação | Depois de recuperar os valores de uma tentativa inválida, atualizar o formulário. Os dados temporários não devem reaparecer automaticamente. | Aprovado — após atualizar, os três campos vieram vazios. |
| 13 | Consulta sem cadastro | Abrir `resultado.php` sem ter realizado cadastro na sessão. | Exibir "Nenhum aluno cadastrado nesta sessão.", sem gerar avisos ou erros. | Aprovado — HTTP 200 com "Nenhum aluno cadastrado nesta sessão." e nenhum aviso ou erro. |

## Como executar

1. Instalar ou utilizar um ambiente com PHP disponível.
2. Extrair a pasta `06_Portal_do_Aluno`.
3. Abrir o terminal na pasta do projeto.
4. Executar o servidor local:

   ```bash
   php -S localhost:8000
   ```

5. Acessar `http://localhost:8000` no navegador.
6. Executar os cenários descritos nas tabelas.
7. Preencher a coluna "Resultado obtido / Status" com `Aprovado` ou `Reprovado`, incluindo uma observação quando necessário.
8. Salvar este arquivo atualizado junto com o projeto.

## Conclusão dos testes

- Total de cenários documentados: 13
- Aprovados: 13
- Reprovados: 0
- Não executados: 0

**Observações finais:**

Os 13 cenários foram executados em 07/12/2026, sem alterar o código do projeto, com o servidor embutido do PHP (`php -S localhost:8000`) e o `curl` mantendo o cookie de sessão entre as requisições. Os resultados foram conferidos pelo código HTTP, pelo cabeçalho `Location` e pelo HTML retornado. O log do servidor não registrou avisos nem erros.

Como não foi usado navegador, a aparência visual (por exemplo, do cabeçalho e do rodapé no cenário 1) não foi avaliada; verificou-se apenas a presença dos elementos no HTML. Se for exigida a execução em navegador, repetir o roteiro e atualizar esta tabela.
