# 💳 BankAPI

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

Uma API simples desenvolvida em **Laravel 12** e **PHP 8.4** para simular transferências bancárias entre usuários.  
Este projeto foi criado com foco em estudos de **APIs RESTful**, **migrations**, **validação de regras de negócio** e boas práticas com Laravel.

---

## 🚀 Funcionalidades

- 👤 **Usuários**
  - Criar, listar, atualizar e excluir usuários
  - Usuários possuem saldo e um tipo (`user` ou `merchant`)

- 💸 **Transações**
  - Realizar transferências entre usuários
  - Listar todas as transações
  - Buscar transações por ID ou por usuário

---

## ⚖️ Regras de negócio

- ❌ Usuários **não podem transferir mais do que possuem** no saldo.  
- 🏪 Usuários do tipo `merchant` **somente recebem transferências** – não podem enviar.

---

## 🗄️ Estrutura do Banco de Dados

### 🧑‍💼 users

| Coluna | Tipo | Descrição |
|--------|------|------------|
| id | bigint | PK |
| name | string | Nome do usuário |
| balance | decimal(12,2) | Saldo atual |
| type | enum('user', 'merchant') | Tipo de usuário |
| created_at / updated_at | timestamps | Datas automáticas |

---

### 💳 transactions

| Coluna | Tipo | Descrição |
|--------|------|------------|
| id | bigint | PK |
| sender_id | foreignId | ID do remetente |
| receiver_id | foreignId | ID do destinatário |
| amount | decimal(12,2) | Valor transferido |
| sender_balance_after | decimal(12,2) | Saldo do remetente após transferência |
| receiver_balance_after | decimal(12,2) | Saldo do destinatário após transferência |
| created_at / updated_at | timestamps | Datas automáticas |

---

## 📡 Rotas da API

### 👤 Usuários

| Método | Rota | Descrição |
|--------|------|------------|
| GET | `/api/users` | Lista todos os usuários |
| GET | `/api/users/{id}` | Busca usuário por ID |
| POST | `/api/users` | Cadastra novo usuário |
| PUT | `/api/users` | Atualiza um usuário |
| DELETE | `/api/users/{id}` | Remove um usuário |

---

### 💸 Transações

| Método | Rota | Descrição |
|--------|------|------------|
| GET | `/api/transactions` | Lista todas as transações |
| GET | `/api/transactions/{id}` | Busca transação por ID |
| GET | `/api/transactions/user/{id}` | Lista transações por usuário |
| POST | `/api/transactions` | Realiza uma transferência |

---

## 📬 Exemplos de requisições e respostas


### ➕ Criar usuário
**POST** `/api/users`

```json
{
  "name": "João Silva",
  "balance": 1000.00,
  "type": "user"
}
```

### ✅ Resposta 201:

```json
{
  "id": 1,
  "name": "João Silva",
  "balance": "1000.00",
  "type": "user",
  "created_at": "2025-09-24T14:30:00.000000Z",
  "updated_at": "2025-09-24T14:30:00.000000Z"
}
```


### 💸 Realizar transferência
**POST** `/api/transactions`

```json
{
  "sender_id": 1,
  "receiver_id": 2,
  "amount": 150.00
}
```

### ✅ Resposta 201:

```json
{
  "id": 10,
  "sender_id": 1,
  "receiver_id": 2,
  "amount": "150.00",
  "sender_balance_after": "850.00",
  "receiver_balance_after": "1150.00",
  "created_at": "2025-09-24T15:00:00.000000Z",
  "updated_at": "2025-09-24T15:00:00.000000Z"
}
```

### ❌ Exemplo de erro (saldo insuficiente):

```json
{
    "success": false,
    "message": "Not enough balance"
}
```

### ❌ Exemplo de erro (merchant tentando enviar):

```json
{
    "success": false,
    "message": "Merchants can't send, only receive"
}
```

---

## 🛠️ Como rodar localmente

```bash
# Clone o repositório
git clone https://github.com/PhMunhozz/BankAPI.git
cd BankAPI

# Instale as dependências
composer install

# Crie o arquivo de ambiente e gere a chave
cp .env.example .env
php artisan key:generate

# Configure o banco de dados no .env e rode as migrations
php artisan migrate

# Inicie o servidor de desenvolvimento
php artisan serve
```

### A API estará disponível em:
👉 http://localhost:8000

---

## 📚 Tecnologias utilizadas

- Laravel 12
- PHP 8.4
- MySQL
- Composer

---

## 📌 Objetivo do projeto

### Este projeto foi criado com fins educacionais para praticar:

- Criação de APIs RESTful com Laravel
- Estruturação de rotas e controllers
- Uso de migrations e Eloquent ORM
- Validação de regras de negócio
- Organização de um projeto backend moderno

---

## 🧑‍💻 Autor

### 💻 Feito por Paulo Henrique Munhoz