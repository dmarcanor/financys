# Financys - Personal Finance Management API

> **⚠️ Early Development Status**  
> This project is currently in early development. Features may be incomplete, APIs may change, and documentation may be outdated. Use at your own risk.

A comprehensive personal finance management API that allows users to track their accounts, financial movements, and transfers between accounts. Built with a focus on clean architecture, event sourcing, and scalability.

## 🚀 Features

- **Account Management**: Create, read, update, and list financial accounts
- **Account History**: Track all changes to accounts with complete audit trail
- **Authentication**: Secure JWT-based authentication
- **Event Sourcing**: All account changes are tracked as domain events
- **CQRS Pattern**: Separate read and write models for optimal performance
- **Idempotency**: Safe request handling with idempotency keys
- **Multi-database**: PostgreSQL for transactional data, MongoDB for history

## 🛠️ Tech Stack

### Backend
- **PHP 8.3+** - Modern PHP with strict types
- **Laravel 11** - Web application framework
- **PostgreSQL** - Primary relational database
- **MongoDB** - Document storage for account history
- **RabbitMQ** - Message broker for event processing

### Architecture Patterns
- **Domain-Driven Design (DDD)** - Business logic organized by bounded contexts
- **CQRS (Command Query Responsibility Segregation)** - Separate read/write operations
- **Hexagonal Architecture** - Clean separation between domain and infrastructure
- **Event Sourcing** - State changes stored as immutable events
- **Repository Pattern** - Data access abstraction

### Authentication & Security
- **JWT (JSON Web Tokens)** - Stateless authentication
- **Tymon JWT Auth** - Laravel JWT implementation
- **Idempotency Keys** - Prevent duplicate operations

### Testing & Quality
- **Pest** - Elegant PHP testing framework
- **Mockery** - Mocking library for unit tests
- **PHPUnit** - Testing framework

## 🏗️ Architecture Overview

The project follows **Domain-Driven Design** principles with clear separation of concerns:

```
src/Financys/
├── Account/              # Account bounded context
│   ├── Application/      # Use cases (commands, queries)
│   ├── Domain/           # Business logic, entities, value objects
│   └── Infrastructure/   # Database implementations, external services
├── Auth/                 # Authentication bounded context
└── Shared/               # Shared utilities and common code
```

### Key Components

**Domain Layer**
- Entities and Value Objects
- Domain events
- Business rules and invariants
- Repository interfaces

**Application Layer**
- Use cases (Commands and Queries)
- Request/Response DTOs
- Application services
- Event handlers

**Infrastructure Layer**
- Repository implementations
- Database connections (PostgreSQL, MongoDB)
- External service integrations
- Event bus and message queues

### Data Flow

1. **Command Flow (Write)**:
   - Controller → Use Case → Domain → Event → Event Bus → Handler → MongoDB History

2. **Query Flow (Read)**:
   - Controller → Use Case → Repository → PostgreSQL → Response

## 📦 Installation

### Prerequisites
- Docker and Docker Compose
- Git

### Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd financys
   ```

2. **Set up environment**
   ```bash
   cp .env.example .env
   ```

3. **Install dependencies**
   ```bash
   docker compose run --rm composer install
   ```

4. **Generate application key**
   ```bash
   docker compose run --rm php php artisan key:generate
   ```

5. **Generate JWT secret**
   ```bash
   docker compose run --rm php php artisan jwt:secret
   ```

6. **Start the services**
   ```bash
   docker compose up -d
   ```

7. **Run migrations**
   ```bash
   docker compose run --rm php php artisan migrate
   ```

8. **Verify installation**
   ```bash
   curl http://localhost:8000/api/documentation
   ```

## 🔐 Authentication

All protected endpoints require JWT authentication.

### Login

**Endpoint**: `POST /api/login`

**Request**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response**:
```json
{
  "error": [],
  "body": {
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_at": "2024-01-15T11:30:00Z"
  }
}
```

Use the `access_token` in subsequent requests:
```
Authorization: Bearer <access_token>
```

## 📚 API Documentation

### Authentication

#### POST /api/login
Authenticate user and receive JWT token.

**Request Body**:
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Success Response** (200):
```json
{
  "error": [],
  "body": {
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_at": "2024-01-15T11:30:00Z"
  }
}
```

**Error Response** (401):
```json
{
  "error": ["Invalid credentials"],
  "body": []
}
```

### Accounts

#### POST /api/account
Create a new financial account.

**Headers**:
```
Authorization: Bearer <token>
Idempotency-Key: <uuid>
```

**Request Body**:
```json
{
  "id": "550e8400-e29b-41d4-a716-446655440000",
  "code": "SAV001",
  "name": "Savings Account",
  "currency": "USD"
}
```

**Success Response** (200):
```json
{
  "error": [],
  "body": []
}
```

**Error Response** (400):
```json
{
  "error": ["The id field is required."],
  "body": []
}
```

#### GET /api/account
List all accounts owned by the authenticated user.

**Headers**:
```
Authorization: Bearer <token>
```

**Success Response** (200):
```json
{
  "error": [],
  "body": {
    "accounts": [
      {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "userId": "123e4567-e89b-12d3-a456-426614174000",
        "code": "SAV001",
        "name": "Savings Account",
        "balance": 1000.50,
        "currency": "USD"
      }
    ]
  }
}
```

#### GET /api/account/{id}
Get details of a specific account.

**Headers**:
```
Authorization: Bearer <token>
```

**Success Response** (200):
```json
{
  "error": [],
  "body": {
    "id": "550e8400-e29b-41d4-a716-446655440000",
    "userId": "123e4567-e89b-12d3-a456-426614174000",
    "code": "SAV001",
    "name": "Savings Account",
    "balance": 1000.50,
    "currency": "USD"
  }
}
```

**Error Response** (404):
```json
{
  "error": ["Account with ID 550e8400-e29b-41d4-a716-446655440000 not found."],
  "body": []
}
```

#### PUT /api/account/{id}
Update an existing account.

**Headers**:
```
Authorization: Bearer <token>
```

**Request Body**:
```json
{
  "code": "SAV002",
  "name": "Updated Savings Account"
}
```

**Success Response** (200):
```json
{
  "error": [],
  "body": []
}
```

**Error Response** (404):
```json
{
  "error": ["Account with ID 550e8400-e29b-41d4-a716-446655440000 not found."],
  "body": []
}
```

#### GET /api/account/{id}/history
Get the complete change history of an account.

**Headers**:
```
Authorization: Bearer <token>
```

**Success Response** (200):
```json
{
  "error": [],
  "body": {
    "history": [
      {
        "account_id": "550e8400-e29b-41d4-a716-446655440000",
        "user_id": "123e4567-e89b-12d3-a456-426614174000",
        "code": "SAV001",
        "name": "Savings Account",
        "balance": 1000.50,
        "currency": "USD",
        "datetime": "2024-01-15T10:30:00Z"
      },
      {
        "account_id": "550e8400-e29b-41d4-a716-446655440000",
        "user_id": "123e4567-e89b-12d3-a456-426614174000",
        "code": "SAV001",
        "name": "Updated Savings Account",
        "balance": 1500.75,
        "currency": "USD",
        "datetime": "2024-01-16T14:20:00Z"
      }
    ]
  }
}
```

**Error Response** (404):
```json
{
  "error": ["Account with ID 550e8400-e29b-41d4-a716-446655440000 not found."],
  "body": []
}
```

## 🧪 Testing

### Run All Tests
```bash
docker compose run --rm php php artisan test
```

### Run Unit Tests Only
```bash
docker compose run --rm php php artisan test --testsuite=Unit
```

### Run Feature Tests Only
```bash
docker compose run --rm php php artisan test --testsuite=Feature
```

### Run Specific Test File
```bash
docker compose run --rm php vendor/bin/pest tests/Unit/Financys/Account/Application/Create/AccountCreatorTest.php
```

## 📖 API Documentation (Swagger/OpenAPI)

Interactive API documentation is available via Swagger UI.

### Access Swagger UI
```bash
# Generate documentation (already done during setup)
docker compose run --rm php php artisan l5-swagger:generate

# Access the UI
open http://localhost:8000/api/documentation
```

### Features
- Interactive endpoint testing
- Request/response examples
- Authentication support
- Schema validation

## 🔍 Code Quality

### Static Analysis
```bash
docker compose run --rm php vendor/bin/phpstan analyse
```

### Code Style
```bash
# Check code style
docker compose run --rm php vendor/bin/pint --test

# Fix code style
docker compose run --rm php vendor/bin/pint
```

## 📂 Project Structure

```
financys/
├── app/
│   ├── Http/Controllers/     # API Controllers
│   │   ├── Account/          # Account endpoints
│   │   └── Auth/             # Authentication endpoints
│   └── Providers/            # Service providers
├── src/
│   ├── Financys/
│   │   ├── Account/
│   │   │   ├── Application/  # Use cases, DTOs
│   │   │   ├── Domain/       # Entities, events, repositories
│   │   │   └── Infrastructure/ # DB implementations
│   │   ├── Auth/
│   │   └── Shared/
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── tests/
│   ├── Unit/                 # Unit tests
│   └── Feature/              # Integration tests
├── docker-compose.yml        # Docker configuration
└── README.md                 # This file
```

## 🔄 Event Flow

When an account is created or updated:

1. **Command** is executed (e.g., CreateAccount)
2. **Domain Event** is raised (e.g., AccountCreated)
3. **Event Bus** dispatches the event
4. **Event Handlers** process the event:
   - Save account to PostgreSQL
   - Save snapshot to MongoDB history
5. **Response** is returned to client

This ensures complete auditability and eventual consistency.

## 🚧 Roadmap

- [ ] Transfer functionality between accounts
- [ ] Recurring transactions
- [ ] Budget management
- [ ] Financial reports and analytics
- [ ] Multi-currency support
- [ ] Account categories/tags
- [ ] Search and filtering
- [ ] Export to CSV/PDF

## 🤝 Contributing

This project is in early development. Contributions are welcome, but please note:
- The API may change frequently
- Documentation may be incomplete
- Some features are experimental

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 📞 Support

For questions and support, please open an issue on the GitHub repository.

---

**Note**: This project is under active development. Expect breaking changes and incomplete features.
