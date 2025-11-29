# Blog Web II - Sistema MVC com Docker

Este repositório contém a implementação prática da atividade de **Desenvolvimento Web II**, focada na construção de uma aplicação Full Stack utilizando arquitetura **MVC**, persistência via **ORM** e ambiente **Dockerizado**.

O projeto foi desenvolvido para atender rigorosamente aos requisitos funcionais, mapeamento de banco de dados e padrões arquiteturais propostos em sala de aula.

---

## 🐳 Infraestrutura e Dockerização

Para garantir a portabilidade e atender ao requisito de infraestrutura moderna (o "ponto extra"), este projeto foi totalmente **containerizado** utilizando o **Laravel Sail**.

**Arquitetura dos Containers:**
Ao iniciar o ambiente, o `docker-compose` orquestra os seguintes serviços isolados:

1. **App (laravel.test):** Servidor Web Nginx + PHP 8.2.
2. **Database (mysql):** Banco de Dados MySQL 8.0 (persistência de dados).
3. **Cache (redis):** Gerenciamento de sessões e cache.
4. **Mailpit:** Ferramenta para intercepção e testes de e-mail.

**Vantagem Técnica:** Não é necessário possuir PHP, Composer, Servidor Web ou MySQL instalados na máquina host. O ambiente é reprodutível e isolado.

---

## 🚀 Guia de Execução Rápida

Siga os passos abaixo para levantar a aplicação do zero.

### Pré-requisitos

-   **Docker Desktop** (instalado e em execução).
-   Terminal (WSL2 no Windows, Linux ou macOS).

### Passo a Passo

1. **Clone o Repositório:**

    ```bash
    git clone <URL_DO_SEU_REPOSITORIO>
    cd blogweb
    ```

2. **Suba o Ambiente:**
   Este comando realiza o build das imagens e inicia os containers em segundo plano (detached mode).

    ```bash
    ./vendor/bin/sail up -d
    ```

3. **Configuração do Banco de Dados:**
   Execute as _migrations_ para criar a estrutura exata das tabelas no MySQL containerizado.

    ```bash
    ./vendor/bin/sail artisan migrate
    ```

4. **Popular Dados (Seed Automático):**
   Foi criada uma rota utilitária para gerar um usuário e um post de teste, facilitando a correção sem necessidade de cadastro manual inicial.

    - Acesse no navegador: `http://localhost/setup-test`

5. **Acesse a Aplicação:**

    - O sistema estará rodando em: `http://localhost`

---

## 🏗️ Arquitetura do Sistema

O desenvolvimento seguiu estritamente o diagrama ER e as funções lógicas solicitadas no material de apoio.

### 1. Padrão MVC (Model-View-Controller)

A aplicação implementa o MVC nativo do Laravel:

-   **Model (`app/Models`):** Camada de acesso a dados e regras de negócio via Eloquent ORM.
-   **View (`resources/views`):** Camada de apresentação utilizando _Blade Templates_ e **Bootstrap 5** para responsividade e design adaptável.
-   **Controller (`app/Http/Controllers`):** `BlogController` atua como intermediário, processando as requisições HTTP e retornando as views.

### 2. Mapeamento de Banco de Dados (Schema)

As tabelas foram criadas fielmente ao SQL proposto no PDF:

-   **`users`**: Tabela principal de usuários.
    -   _Campos:_ `id`, `nome`, `sobrenome`, `email`, `senha`, `biografia`, `avatar_url`, `data_registro`.
-   **`posts`**: Tabela de conteúdo, vinculada ao usuário via Foreign Key.
    -   _Campos:_ `id`, `titulo`, `corpo`, `data_criacao`, `user_id`.
    -   _Relacionamento:_ 1:N (Um usuário tem muitos posts).
-   **`likes`**: Tabela pivô para relacionamento Muitos-para-Muitos (N:N).
    -   _Campos:_ `user_id`, `post_id`.
    -   _Lógica:_ Chave primária composta para evitar duplicidade.

### 3. Implementação das Funções Solicitadas

Abaixo, o comparativo entre o requisito do PDF e a implementação realizada no `BlogController`:

| Requisito do PDF         | Método Implementado (Laravel/Eloquent)  | Descrição Técnica                                                     |
| :----------------------- | :-------------------------------------- | :-------------------------------------------------------------------- |
| `getUserByEmail(email)`  | `User::where('email', $email)->first()` | Busca registro único via ORM.                                         |
| `getAllPosts(limit)`     | `Post::with('author')->latest()->get()` | Eager Loading para performance (traz dados do autor na mesma query).  |
| `getPostBySearchContent` | `where('corpo', 'like', "%{$search}%")` | Busca SQL usando operador `LIKE` para similaridade.                   |
| `createPost`             | `Post::create($data)`                   | Utiliza*Mass Assignment* seguro para persistência.                    |
| `updateLikes`            | `$post->likes()->toggle($userId)`       | Implementa lógica de "Toggle" (se existe remove, se não existe cria). |

---

## 🛠️ Stack Tecnológica

-   **Backend:** PHP 8.x / Laravel 11
-   **Frontend:** HTML5 / Bootstrap 5 (CDN)
-   **Banco de Dados:** MySQL 8.0
-   **DevOps:** Docker / Docker Compose / Laravel Sail

---

## ✅ Funcionalidades Disponíveis

1. **Listagem de Posts:** Página inicial exibindo todos os posts com nome do autor e data formatada.
2. **Leitura de Post:** Página de detalhe (`show`) para leitura completa do conteúdo.
3. **Criação de Post:** Formulário funcional para inserção de novos registros no banco.
4. **Sistema de Likes:** Botão interativo que contabiliza e atualiza as curtidas em tempo real (Refresh).

---

_Desenvolvido para a disciplina de Desenvolvimento Web II._
