# 📜 Plataforma de Poesias

Uma aplicação Full Stack completa para publicação e gestão de poesias, desenvolvida com **PHP 8.3 (Slim Framework)** e **Vue 3**. O projeto utiliza **Docker** para orquestração de containers e segue padrões de arquitetura limpa (Clean Code, SOLID) e segurança (JWT).

---

## 🚀 Tecnologias Utilizadas

### Backend
* **Linguagem:** PHP 8.3
* **Framework:** Slim 4
* **Banco de Dados:** MySQL 8.0
* **Arquitetura:** MVC com Services & Repositories
* **Destaques:** Autenticação JWT, Upload de Imagens, PSR-4, PDO, PHP-DI.

### Frontend
* **Framework:** Vue.js 3 (Composition API)
* **Build Tool:** Vite
* **Estado:** Pinia
* **Roteamento:** Vue Router
* **Estilização:** Bootstrap 5 (Dark Mode)
* **HTTP Client:** Axios (com Interceptors)

### Infraestrutura
* **Docker:** Containers para Nginx, PHP-FPM e MySQL.
* **Docker Compose:** Orquestração do ambiente.

---

## ✨ Funcionalidades

* **Autenticação:** Registro e Login de usuários com Token JWT.
* **Mural Público:** Listagem de poesias visível para visitantes, com filtro de busca em tempo real.
* **Dashboard Privado:** Área restrita onde o usuário gerencia suas próprias obras.
* **CRUD Completo:** Criar, Ler, Editar e Excluir poesias.
* **Perfil do Usuário:** Edição de dados cadastrais, troca de senha e **upload de foto de perfil**.
* **Segurança:** Proteção contra injeção SQL, senhas criptografadas (Bcrypt), validação de upload e rotas protegidas.

---

## 🔧 Instalação e Execução

Certifique-se de ter o **Docker** e o **Docker Compose** instalados.

1.  **Clone o repositório:**
    ```bash
    git clone [https://github.com/seu-usuario/poetry-platform.git](https://github.com/seu-usuario/poetry-platform.git)
    cd poetry-platform
    ```

2.  **Suba os containers:**
    ```bash
    docker-compose up -d --build
    ```

3.  **Instale as dependências do Backend:**
    ```bash
    docker exec -it poetry_php composer install
    ```

4.  **Instale o Banco de Dados:**
    ```bash
    docker exec -it poetry_php php install_db.php
    ```

5.  **Instale e inicie o Frontend:**
    Em um novo terminal, na pasta `frontend`:
    ```bash
    cd frontend
    npm install
    npm run dev
    ```

6.  **Acesse:**
    * Frontend: `http://localhost:5173`
    * API: `http://localhost:8080`

---

## 📂 Estrutura de Diretórios

```text
poetry-platform/
├── backend/
│   ├── public/          # Entry point e Uploads
│   ├── src/
│   │   ├── Config/      # Conexão DB
│   │   ├── Controllers/ # Lógica HTTP
│   │   ├── Models/      # Entidades
│   │   ├── Repositories/# Acesso ao Banco
│   │   ├── Services/    # Regras de Negócio
│   │   └── Middleware/  # Auth JWT e CORS
├── frontend/
│   ├── src/
│   │   ├── components/  # Navbar, Footer
│   │   ├── services/    # Configuração Axios
│   │   ├── stores/      # Estado Pinia (Auth)
│   │   └── views/       # Páginas (Home, Dashboard, Profile)
├── docker/              # Configurações Nginx/PHP
└── docker-compose.yml