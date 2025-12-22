## Api de Gestao de Pessoas
Esta é uma API RESTful desenvolvida em Laravel 12 para o gerenciamento de usuários, perfis e endereços, com suporte a filtros avançados e padronização DTO via API Resources.

## Pré-requisitos
Para rodar este projeto, você precisa ter instalado:
* PHP: 8.2 ou superior
* Composer: v2.x
* Banco de Dados: MySQL 8.0
* Ferramenta de API: Postman

## Como Rodar o Projeto em sua maquina local

1.Clonar o Repositório 

    git@github.com:Luizhb93/Api_gestao_pessoas.git

1.1.Entrar na pasta do projeto
    cd Api_gestao_pessoas

2.Instalar Dependências
    composer install

3.Configurar o Ambiente
Copie o arquivo de exemplo e configure suas credenciais de banco de dados:
    cp .env.example .env

Abra o arquivo .env e ajuste as linhas DB_DATABASE, DB_USERNAME e DB_PASSWORD.
Obs: Criar o banco de dados que vai ser usado porque o laravel não cria o banco.
Ex: CREATE DATABASE [nome_do_banco_de_dados];

4. Gerar Chave da Aplicação
    php artisan key:generate

5. Rodar Migrations e Seeders
Este comando criará as tabelas e populará os dados mestres (Estados, Cidades e Perfis):
    php artisan migrate --seed

6. Iniciar o Servidor
    php artisan serve

A API estará disponível em: http://localhost:8000

## Endpoints Principais
Usuários (/api/users)
 *  GET /api/users - - Lista usuários com paginação (10 por página) e ordenação por nome.
    * Filtros: name, cpf, email, created_from, created_to.
 *  POST /api/users - Cadastra novo usuário
 *  PUT /api/users/{id} - Atualiza um usuário
 *  DELETE /api/users/{id} - Remove um usuário

 * Endereços(/api/addresses)
 *  POST /api/users/{user_id}/addresses - Cadastra um endereço para um usuário
 *  PUT /api/addresses/{id} - Atualiza um endereço existente.
 *  DELETE /api/addresses/{id} - Remove um endereço.

 * Perfis  e Localidades
 *  GET /api/profiles - Lista todos os perfis de acesso disponíveis.
 *  GET /api/states - Lista todos os estados
 *  GET /api/states/{id}/cities - Lista cidades de um estado específico


 ## Tecnologias Utilizadas
 
 * Framework: Laravel 12.0
 * Linguagem: PHP 8.4.1 
 * Banco de Dados: MySQL 8.0
 * Gerenciador: composer 2.8.12