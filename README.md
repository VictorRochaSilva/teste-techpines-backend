# 🎵 Top 5 Tião Carreiro - Backend

A API que alimenta o frontend! Feita com Laravel 11, bem organizada e seguindo boas práticas. Aqui que rola toda a lógica de negócio, autenticação e integração com o YouTube.

## 🏗️ Como organizei o código

### **Padrões que usei**
- **SOLID** - Código limpo e fácil de manter
- **Repository Pattern** - Separei a lógica de banco
- **Service Layer** - Regras de negócio organizadas
- **Form Requests** - Validação automática
- **API Resources** - Formatação consistente dos dados
- **Laravel Sanctum** - Autenticação que funciona de verdade

### **Estrutura de Pastas**
```
app/
├── Contracts/           # Interfaces (IReadableRepository, IWritableRepository, etc.)
├── Repositories/        # Implementação dos repositórios
├── Services/           # Lógica de negócio (SongService, YouTubeService)
├── Http/
│   ├── Controllers/Api/ # Controllers da API
│   ├── Requests/       # Validação de formulários
│   └── Resources/      # Formatação de dados
├── Models/             # Models Eloquent
└── Providers/          # Service Providers
```

## 🛠️ Tecnologias

- **PHP 8.1+**
- **Laravel 11**
- **PostgreSQL**
- **Laravel Sanctum** (autenticação)
- **Docker & Docker Compose**
- **Guzzle HTTP** (web scraping YouTube)

## 🚀 Como rodar a API

### **Com Docker (bem mais fácil)**

```bash
# Entra na pasta do backend
cd backend

# Sobe tudo (Laravel + PostgreSQL)
docker-compose up -d

# Roda as migrações e popula o banco
docker-compose exec laravel php artisan migrate --seed

# Testa se tá funcionando
curl http://localhost:8000/api/songs/top
```

### **Local mesmo (se quiser complicar)**

```bash
# Instala as dependências
composer install

# Copia o .env e gera a chave
cp .env.example .env
php artisan key:generate

# Configura o banco no .env (PostgreSQL)
# DB_CONNECTION=pgsql
# DB_HOST=localhost
# etc...

# Roda as migrações
php artisan migrate --seed

# Inicia o servidor
php artisan serve
```

## 🐳 Comandos Docker Úteis

```bash
# Iniciar serviços
docker-compose up -d

# Parar serviços
docker-compose down

# Ver logs
docker-compose logs -f laravel

# Acessar container Laravel
docker-compose exec laravel bash

# Acessar container PostgreSQL
docker-compose exec postgres psql -U top5_user -d top5_tiao_carreiro

# Executar comandos Artisan
docker-compose exec laravel php artisan [comando]

# Limpar cache
docker-compose exec laravel php artisan config:clear
docker-compose exec laravel php artisan cache:clear
```

## 🔐 Credenciais de Acesso

### **Usuário Administrador**
Após rodar o `migrate --seed`, um usuário admin é criado automaticamente:

- **Email:** `admin@top5tiao.com`
- **Senha:** `admin123`

### **Como testar o login:**
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@top5tiao.com",
    "password": "admin123"
  }'
```

### **Frontend Admin:**
- Acesse: `http://localhost:3000/admin/login`
- Use as credenciais acima
- Será redirecionado para o painel administrativo

## 🧪 Testes

### **Rodar todos os testes:**
```bash
php artisan test
```

### **Rodar apenas testes unitários:**
```bash
php artisan test --testsuite=Unit
```

### **Rodar apenas testes de feature:**
```bash
php artisan test --testsuite=Feature
```

### **Rodar com cobertura de código:**
```bash
php artisan test --coverage
```

### **Testes disponíveis:**
- **YouTubeServiceTest** - Testa extração de video ID do YouTube
- **FormValidationTest** - Testa validação de URLs, emails e senhas
- **SongApiTest** - Testa endpoints da API de músicas
- **AuthApiTest** - Testa endpoints de autenticação

## 📚 Endpoints que criei

### **Base URL:** `http://localhost:8000/api`

### **🔐 Login/Registro**
| Método | Endpoint | O que faz | Precisa login? |
|--------|----------|-----------|----------------|
| POST | `/auth/register` | Cria conta nova | ❌ |
| POST | `/auth/login` | Faz login | ❌ |
| POST | `/auth/logout` | Desloga | ✅ |

### **🎵 Músicas (qualquer um pode ver)**
| Método | Endpoint | O que faz | Precisa login? |
|--------|----------|-----------|----------------|
| GET | `/songs/top` | Pega o top 5 | ❌ |
| GET | `/songs` | Lista todas (paginada) | ❌ |
| POST | `/songs/suggest` | Sugere uma música | ❌ |

### **👑 Admin (só quem tem conta)**
| Método | Endpoint | O que faz | Precisa login? |
|--------|----------|-----------|----------------|
| GET | `/admin/songs/pending` | Músicas pra aprovar | ✅ |
| POST | `/admin/songs/{id}/approve` | Aprova uma música | ✅ |
| POST | `/admin/songs/{id}/reject` | Rejeita uma música | ✅ |
| GET | `/admin/songs` | Todas as músicas | ✅ |
| POST | `/admin/songs` | Cria música nova | ✅ |
| GET | `/admin/songs/{id}` | Vê uma música | ✅ |
| PUT | `/admin/songs/{id}` | Atualiza música | ✅ |
| DELETE | `/admin/songs/{id}` | Deleta música | ✅ |

## 🔐 Autenticação

### **Registro**
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "João Silva",
    "email": "joao@email.com",
    "password": "12345678",
    "password_confirmation": "12345678"
  }'
```

### **Login**
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "joao@email.com",
    "password": "12345678"
  }'
```

### **Usar Token**
```bash
curl -X GET http://localhost:8000/api/admin/songs/pending \
  -H "Authorization: Bearer SEU_TOKEN_AQUI"
```

## 📊 Estrutura do Banco

### **Tabela: users**
```sql
- id (uuid, primary key)
- name (string)
- email (string, unique)
- password (string, hashed)
- created_at (timestamp)
- updated_at (timestamp)
```

### **Tabela: songs**
```sql
- id (uuid, primary key)
- title (string)
- views (bigint)
- youtube_id (string, unique)
- thumbnail (string)
- status (enum: pending, approved, rejected)
- user_id (uuid, foreign key, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

## 🧪 Testes

```bash
# Executar todos os testes
docker-compose exec laravel php artisan test

# Executar testes específicos
docker-compose exec laravel php artisan test --filter=SongTest

# Executar com coverage
docker-compose exec laravel php artisan test --coverage
```

## 🔧 Configuração

### **Variáveis de Ambiente (.env)**
```env
APP_NAME="Top 5 Tião Carreiro"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=top5_tiao_carreiro
DB_USERNAME=top5_user
DB_PASSWORD=top5_password

SANCTUM_STATEFUL_DOMAINS=localhost:3000
```

### **CORS**
Configurado para aceitar requisições do frontend em `http://localhost:3000`.

## 📝 Exemplos de Uso

### **Sugerir Música**
```bash
curl -X POST http://localhost:8000/api/songs/suggest \
  -H "Content-Type: application/json" \
  -d '{
    "youtube_url": "https://www.youtube.com/watch?v=VIDEO_ID"
  }'
```

### **Aprovar Música**
```bash
curl -X POST http://localhost:8000/api/admin/songs/ID_DA_MUSICA/approve \
  -H "Authorization: Bearer SEU_TOKEN"
```

### **Listar Músicas Paginadas**
```bash
curl "http://localhost:8000/api/songs?page=1&per_page=10"
```

## 🐛 Troubleshooting

### **Erro de Conexão com Banco**
```bash
# Verificar se PostgreSQL está rodando
docker-compose ps postgres

# Ver logs do PostgreSQL
docker-compose logs postgres

# Recriar container
docker-compose down
docker-compose up -d postgres
```

### **Erro de Permissões**
```bash
# Ajustar permissões
docker-compose exec laravel chmod -R 775 storage bootstrap/cache
```

### **Cache Issues**
```bash
# Limpar todos os caches
docker-compose exec laravel php artisan optimize:clear
```

## 📈 Performance

- **Paginação** implementada para listas grandes
- **Cache** de queries com Eloquent
- **Índices** no banco para consultas otimizadas
- **Validação** no backend para segurança

## 🔒 Segurança

- **Sanctum** para autenticação stateless
- **Validação** rigorosa com Form Requests
- **CORS** configurado adequadamente
- **Rate Limiting** (pode ser implementado)
- **Sanitização** de dados de entrada

---

**Versão:** 2.0  
**Laravel:** 11.x  
**PHP:** 8.1+  
**Última atualização:** Setembro 2024