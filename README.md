# 📋 Laravel User Management System

Sistema de gerenciamento de usuários desenvolvido com Laravel 12, demonstrando competências em desenvolvimento full-stack PHP.

## 🚀 Funcionalidades

- ✅ **CRUD Completo de Usuários**
  - Listagem com paginação
  - Criação de novos usuários
  - Edição de usuários existentes
  - Exclusão de usuários
  - Visualização detalhada

- ✅ **Sistema de E-mail**
  - Envio de relatórios em PDF por e-mail
  - Templates HTML e texto

- ✅ **Geração de PDF**
  - Relatórios de usuários exportáveis
  - Integração com DomPDF

- ✅ **Interface Responsiva**
  - Layout admin moderno
  - Componentes Blade reutilizáveis
  - Alertas dinâmicos

- ✅ **Validação de Dados**
  - Form Requests personalizados
  - Validação server-side

## 🛠️ Tecnologias Utilizadas

- **PHP** 8.2+
- **Laravel** 12
- **MySQL** / MariaDB
- **Blade Templates**
- **DomPDF** - Geração de PDF
- **Composer** - Gerenciamento de dependências
- **Git** - Versionamento

## 📦 Dependências Principais

```json
{
  "laravel/framework": "^12.0",
  "barryvdh/laravel-dompdf": "^3.0",
  "lucascudo/laravel-pt-br-localization": "^3.0"
}
```

## ⚙️ Instalação

### Pré-requisitos

- PHP >= 8.2
- Composer
- MySQL/MariaDB
- Node.js e NPM (opcional para assets)

### Passos

1. **Clone o repositório**
```bash
git clone https://github.com/CarlosHenriqueTI/projectLaravel12.git
cd projectLaravel12
```

2. **Instale as dependências**
```bash
composer install
```

3. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure o banco de dados**

Edite o arquivo `.env` com suas credenciais:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

5. **Execute as migrations**
```bash
php artisan migrate
```

6. **Inicie o servidor**
```bash
php artisan serve
```

Acesse: `http://localhost:8000`

## 📂 Estrutura do Projeto

```
projectLaravel12/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── UserController.php
│   │   └── Requests/
│   │       └── UserRequest.php
│   ├── Mail/
│   │   └── UserPdfMail.php
│   └── Models/
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── users/
│   │   ├── emails/
│   │   ├── layouts/
│   │   └── components/
│   ├── css/
│   └── js/
└── routes/
    └── web.php
```

## 🔧 Rotas Principais

| Método | Rota | Ação |
|--------|------|------|
| GET | `/users` | Listar usuários |
| GET | `/users/create` | Formulário de criação |
| POST | `/users` | Criar usuário |
| GET | `/users/{id}` | Visualizar usuário |
| GET | `/users/{id}/edit` | Formulário de edição |
| PUT | `/users/{id}` | Atualizar usuário |
| DELETE | `/users/{id}` | Deletar usuário |
| GET | `/users/{id}/generate-pdf` | Gerar PDF |

## 📧 Configuração de E-mail

Para testar o envio de e-mails, configure no `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

## 🧪 Testes

```bash
php artisan test
```

## 📝 Branches e GitHub Flow

Este projeto segue o **GitHub Flow**:

- `main` - Branch principal (produção)
- `feature/database-setup` - Configuração de banco de dados
- `feature/user-management` - CRUD de usuários
- `feature/email-system` - Sistema de e-mails
- `feature/frontend-assets` - Assets frontend
- `feature/documentation` - Documentação

### Padrão de Commits

- `feat:` - Nova funcionalidade
- `fix:` - Correção de bug
- `docs:` - Documentação
- `style:` - Formatação
- `refactor:` - Refatoração

## 👨‍💻 Autor

**Carlos Henrique**
- GitHub: [@CarlosHenriqueTI](https://github.com/CarlosHenriqueTI)

## 📄 Licença

Este projeto é open-source e está disponível sob a licença MIT.

---

⭐ **Desenvolvido com Laravel e dedicação para demonstrar competências profissionais em PHP**