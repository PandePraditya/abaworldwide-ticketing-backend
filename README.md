# Laravel Ticketing System API

A professional RESTful Ticketing System built with Laravel. This project is designed to demonstrate a clean, scalable, and secure ticket management API with role‑based access control.

---

## Overview

This system allows:

* Users to create and manage their own support tickets
* Admins to manage all tickets and respond
* Secure access using authentication
* Public ticket identifiers using ticket codes instead of numeric IDs

This project follows professional Laravel best practices including Policies, API Resources, Form Requests, Factories, and Seeders.

---

## Features

* Role‑based access control (Admin and User, no superadmin)
* Ticket creation
* Ticket replies
* Ticket status management
* Ticket code as public identifier
* Authorization using Policies
* Form Request validation
* API Resources for response formatting
* Database Factories and Seeders
* Professional RESTful structure

---

## Tech Stack

* Laravel 12
* PHP 8.3+
* MySQL
* Laravel Sanctum
* Eloquent ORM

---

## Installation

### 1. Clone Repository

```bash
git clone https://github.com/pandepraditya/ticketing-abaworldwide-backend.git
cd ticketing-abaworldwide-backend
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
```

Configure database in `.env`

```env
DB_DATABASE=ticketing
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Migration

```bash
php artisan migrate
```

### 6. Run Seeder (Optional)

```bash
php artisan db:seed
```

### 7. Run Server

```bash
php artisan serve
```

---

## Authentication

This project uses Laravel Sanctum for authentication.

Example login request:

```
POST /api/auth/login
```

Use token in header:

```
Authorization: Bearer {token}
```

---

## Roles and Permissions

### User

Can:

* Create ticket
* View own tickets
* Reply to own tickets

Cannot:

* View other users tickets
* Change ticket status

### Admin

Can:

* View all tickets
* Reply to any ticket
* Update ticket status
* Access dashboard statistics

---

## Ticket Example

```json
{
  "code": "TK-2026-ZK7VJ",
  "subject": "Login Issue",
  "description": "Cannot login to system",
  "status": "open",
  "created_at": "2026-02-20"
}
```

---

## API Endpoints

### Tickets

| Method | Endpoint                  | Description       |
| ------ | ------------------------- | ----------------- |
| GET    | /api/tickets              | Get tickets       |
| POST   | /api/tickets              | Create ticket     |
| GET    | /api/tickets/{code}       | Get ticket detail |
| POST   | /api/tickets/{code}/reply | Reply to ticket   |

---

## Project Structure

```
app/
 ├── Models/
 ├── Http/
 │    ├── Controllers/
 │    ├── Requests/
 │    ├── Resources/
 │
 database/
 ├── factories/
 ├── seeders/
```

---

## Testing

Run tests:

```bash
php artisan test
```

---

## Security

This project implements:

* Authorization Policies
* Role‑based access
* Ticket ownership protection
* Validated requests

---

## Purpose

This project was built for:

* Portfolio demonstration
* Learning professional Laravel architecture
* Demonstrating secure API development

---

## License

This project is open‑source and available for educational purposes.
