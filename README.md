# Simple Task Management API

## 📌 Deskripsi

Simple Task Management API adalah REST API sederhana untuk mengelola task dengan fitur:

- CRUD Task
- Token-based Authentication (Bearer Token)
- Validasi request
- Pagination
- Response JSON + HTTP Status Code

API ini dibuat menggunakan **Laravel** dan **SQLite**, tanpa frontend.

---

## 🛠️ Tech Stack

- PHP >= 8.2
- Laravel 11
- SQLite
- Token Authentication (Custom Middleware)

---

## ⚙️ Cara Install

### 1️⃣ Clone Repository

```bash
git clone <repo-url>
cd simple-task-api
```

### 2️⃣ Install Dependency

```bash
composer install
```

### 3️⃣ Setup Environment

Copy file `.env`:

```bash
cp .env.example .env
```

Generate app key:

```bash
php artisan key:generate
```

### 4️⃣ Setup SQLite

Buat file database:

```bash
touch database/database.sqlite
```

Edit `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE={Local path}/database/database.sqlite
```

> Gunakan absolute path sesuai lokasi project kamu

### 5️⃣ Migrate & Seed

```bash
php artisan migrate --seed
```

### 6️⃣ Jalankan Server

```bash
php artisan serve
```

API akan berjalan di:

```
http://127.0.0.1:8000
```

---

## 🔐 Authentication

Gunakan Bearer Token di setiap request (kecuali login):

```
Authorization: Bearer secret-token-123
```

Jika token:

- Tidak ada → `401 Unauthorized`
- Salah → `401 Unauthorized`

---

## 📡 Endpoint List

### 1️⃣ Login

**POST** `/api/login`

Request:

```json
{
    "email": "admin@test.com",
    "password": "password"
}
```

Response sukses (200):

```json
{
    "token": "secret-token-123"
}
```

Response gagal (401):

```json
{
    "message": "Invalid credentials"
}
```

---

### 2️⃣ Get List Tasks

**GET** `/api/tasks`

Header:

```
Authorization: Bearer secret-token-123
```

Response (200):

```json
{
    "message": "Task list",
    "data": {
        "current_page": 1,
        "data": []
    }
}
```

---

### 3️⃣ Get Detail Task

**GET** `/api/tasks/{id}`

Response (200):

```json
{
    "message": "Task detail",
    "data": {}
}
```

Jika tidak ditemukan (404):

```json
{
    "message": "Task not found"
}
```

---

### 4️⃣ Create Task

**POST** `/api/tasks`

Request:

```json
{
    "title": "Belajar Laravel",
    "description": "Simple Task API",
    "status": "pending"
}
```

Validasi:

- title wajib
- status hanya `pending` atau `done`

Response (201):

```json
{
    "message": "Task created",
    "data": {}
}
```

---

### 5️⃣ Update Task

**PUT** `/api/tasks/{id}`

Boleh update sebagian field.

Jika tidak ditemukan (404):

```json
{
    "message": "Task not found"
}
```

Response sukses (200):

```json
{
    "message": "Task updated",
    "data": {}
}
```

---

### 6️⃣ Delete Task

**DELETE** `/api/tasks/{id}`

Response sukses (200):

```json
{
    "message": "Task deleted"
}
```

---

## ❗ Error Handling

| Kondisi                 | HTTP Status |
| ----------------------- | ----------- |
| Token tidak ada / salah | 401         |
| Validasi gagal          | 400         |
| Data tidak ditemukan    | 404         |
| Success GET             | 200         |
| Success POST            | 201         |

---

## 🌟 Bonus Implemented

- Pagination
- Custom Middleware Auth
- Centralized Response Message & Status Code

---

## 🧠 Catatan

Project ini dibuat untuk kebutuhan **technical test backend / fullstack**, dengan fokus pada:

- Struktur kode
- Best practice API
- Clean & maintainable code

---

## 👤 Author

Egho Pratama
