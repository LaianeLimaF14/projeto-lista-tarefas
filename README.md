# Projeto: Sistema de Gestão de Tarefas e Produtos

Este é um sistema de gerenciamento de tarefas pessoais e produtos, desenvolvido com PHP (padrão MVC) e MySQL, utilizando XAMPP para ambiente de desenvolvimento local.

## Pré-requisitos
* XAMPP instalado (Apache e MySQL).
* Navegador web atualizado.

## Configuração do Banco de Dados
1. Inicie os serviços do **Apache** e **MySQL** no Painel de Controle do XAMPP.
2. Acesse `http://localhost/phpmyadmin`.
3. Crie um banco de dados chamado `lista_tarefas_db`.
4. Clique na aba **SQL** e importe o conteúdo do arquivo `database.sql` presente na raiz deste projeto.

## Instalação
1. Clone este repositório ou baixe os arquivos para dentro da pasta `htdocs` do seu XAMPP (ex: `C:\xampp\htdocs\projeto-lista-tarefas`).
2. Caso o sistema solicite autenticação no banco, certifique-se de que o usuário `root` está configurado sem senha no arquivo `config.inc.php` do seu phpMyAdmin (`$cfg['Servers'][$i]['AllowNoPassword'] = true;`).

## Arquitetura e Design Patterns
O projeto foi estruturado utilizando padrões de projeto (Design Patterns) para garantir escalabilidade e manutenção:

* **MVC (Model-View-Controller):** Separação de responsabilidades em três camadas. A **View** cuida da interface, o **Controller** gerencia a lógica de negócio e o **Model** trata os dados.
* **Singleton:** Aplicado na classe de conexão com o banco de dados (`Database.php`). Garante que apenas uma instância de conexão seja criada durante toda a execução, otimizando o uso de recursos do servidor.
* **DAO (Data Access Object):** Utilizado nos modelos para abstrair o acesso ao banco de dados. Separa o código SQL da lógica da aplicação, permitindo que a persistência de dados seja gerenciada de forma centralizada e segura.

## Como Executar
1. Certifique-se de que o Apache e o MySQL estão ativos.
2. Abra o navegador e acesse: `http://localhost/projeto-lista-tarefas`
3. O sistema redirecionará automaticamente para a tela de Login/Cadastro.

## Estrutura do Projeto
* **/config**: Arquivos de configuração e conexão (Singleton).
* **/controllers**: Lógica de controle do sistema.
* **/models**: Camada de persistência de dados (DAO).
* **/views**: Interfaces do usuário (HTML/PHP).
* **/index.php**: Ponto único de entrada e roteamento.

## Funcionalidades
* Autenticação segura com Bcrypt.
* Gestão de tarefas (CRUD) individual por usuário.
* Gestão de produtos (CRUD) individual por usuário.