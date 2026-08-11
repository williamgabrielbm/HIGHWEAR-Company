# HIGHWEAR Company

Projeto acadêmico de e-commerce desenvolvido como Trabalho de Conclusão de Curso do **Técnico em Informática**.

A aplicação reúne uma vitrine de produtos, autenticação de usuários, carrinho de compras, fluxo de checkout e recursos administrativos para gerenciamento do catálogo.

## Funcionalidades

- Cadastro e autenticação de clientes
- Diferenciação entre acesso de cliente e administrador
- Catálogo e página de detalhes dos produtos
- Carrinho de compras com controle de quantidade
- Fluxo de checkout e atualização de estoque
- Cadastro, listagem e alteração de produtos
- Recuperação e troca de senha
- Páginas institucionais e de contato

## Tecnologias

- PHP
- MySQL
- HTML5 e CSS3
- Tailwind CSS 2
- Bootstrap
- JavaScript
- Sessões PHP

## Como executar localmente

1. Instale um ambiente com Apache, PHP e MySQL, como XAMPP ou WampServer.
2. Coloque os arquivos do projeto no diretório público do servidor.
3. Crie um banco MySQL chamado `highwear`.
4. Configure uma estrutura compatível com as tabelas de clientes, produtos e vendas utilizadas pelo código.
5. Revise as credenciais de conexão presentes nos arquivos PHP.
6. Acesse o projeto pelo endereço do seu servidor local.

> O esquema SQL não está incluído atualmente. A documentação da estrutura do banco é uma melhoria planejada.

## Estrutura principal

- `site.php`: vitrine principal
- `produto.php` e `detalhes.php`: catálogo e detalhes
- `cart.php` e `processarcompra.php`: carrinho e checkout
- `login.php`, `register.php` e `autenticacao.php`: acesso de usuários
- `listarproduto.php`, `cadastrarproduto.php` e `alterarproduto.php`: administração do catálogo

## Segurança e finalidade

Este repositório representa um **protótipo educacional** e não deve ser usado em produção ou com dados reais sem revisão. Entre as melhorias necessárias estão:

- armazenamento seguro de senhas com hash;
- parametrização de todas as consultas SQL;
- validação e sanitização de entradas;
- proteção CSRF e endurecimento das sessões;
- uso de variáveis de ambiente para credenciais;
- integração com um provedor de pagamentos, sem armazenar dados de cartão.

## Aprendizados

O projeto permitiu praticar desenvolvimento web full stack, integração com banco de dados, autenticação, sessões, CRUD de produtos e construção de fluxos de e-commerce.

---

Desenvolvido por [William Gabriel Meneghini](https://github.com/williamgabrielbm).
