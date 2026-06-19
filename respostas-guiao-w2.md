| 3b | Ficheiro | O que foi feito |
|---|---|---|
| Registo de acessos | `login.php`, `includes/utilizadores.php` | Atualizacao do campo `ultimo_acesso` quando o utilizador faz login. |
| Consulta de acessos | `consultar_acessos.php` | Listagem dos utilizadores com `id`, `username` e `ultimo_acesso`. |
| Base de dados | `db_setup.php` | Criacao/garantia da tabela `utilizadores` com o campo `ultimo_acesso`. |

| Exercicio 4 | Ficheiro | O que foi feito |
|---|---|---|
| Catalogo de eventos | `eventos.php`, `includes/eventos.php` | Listagem dos eventos disponiveis a partir da base de dados. |
| Detalhes e inscricao | `detalhes.php` | Apresentacao dos detalhes do evento e inscricao de utilizadores autenticados. |
| Dashboard | `dashboard.php` | Area protegida para consulta e gestao dos eventos. |
| Imagens | `images/evento1.svg`, `images/evento3.svg` | Correcao das imagens SVG que nao carregavam por causa da codificacao dos acentos. |
