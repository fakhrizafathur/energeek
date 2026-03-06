# AI_USAGE.md

## Overview

Dokumen ini menjelaskan penggunaan AI selama proses pengembangan aplikasi **Task & Project Tracker**.

AI digunakan sebagai alat bantu untuk mempercepat penulisan kode, brainstorming arsitektur, serta membantu proses debugging. Sebagian besar implementasi, struktur proyek, dan integrasi antar modul tetap dilakukan secara manual oleh developer.

---

## AI Tools Used

### GitHub Copilot

* AI Model: Claude Haiku 4.5 (via GitHub Copilot Chat)
* Usage Scope:

  * Code suggestion / auto-completion
  * Small code snippets generation
  * Refactoring suggestions
  * Documentation drafting
  * Debugging assistance

AI tidak digunakan untuk menghasilkan keseluruhan proyek secara otomatis, tetapi hanya sebagai assistant selama development.

---

## MCP & Tools Used

### File & Code Tools

| MCP / Tool                   | Kegunaan                                                        |
| ---------------------------- | --------------------------------------------------------------- |
| create_file                  | Membuat file baru seperti controller, model, atau vue component |
| read_file                    | Membaca konfigurasi dan file kode untuk dianalisis              |
| replace_string_in_file       | Memperbaiki atau refactor kode                                  |
| multi_replace_string_in_file | Mengubah beberapa bagian kode sekaligus                         |

---

### Code Search Tools

| MCP / Tool      | Kegunaan                                     |
| --------------- | -------------------------------------------- |
| grep_search     | Mencari pattern tertentu di dalam project    |
| file_search     | Menemukan file berdasarkan nama atau pattern |
| semantic_search | Pencarian kode berdasarkan deskripsi         |

---

### Terminal / Command Tools

| MCP / Tool      | Kegunaan                                                  |
| --------------- | --------------------------------------------------------- |
| run_in_terminal | Menjalankan command seperti composer, npm, migration, dll |

Contoh command yang dijalankan selama development:

```
composer install
php artisan migrate
php artisan db:seed
npm install
npm run dev
```

---

# Prompts Used During Development

Berikut beberapa contoh prompt yang digunakan saat memanfaatkan AI.

---

## 1. Database Design

Prompt:

```
Create database models and migrations for a task management system with:

Users
Projects
Tasks
Categories

Include relationships between models using Laravel Eloquent ORM.
```

Tujuan penggunaan AI:

* Membantu merancang struktur migration
* Memastikan relasi Eloquent sudah sesuai best practice

Implementasi akhir tetap disesuaikan secara manual dengan ERD yang digunakan.

---

## 2. Authentication Controller

Prompt:

```
Create a Laravel authentication controller with:

Login using email and password
Return API token using Laravel Sanctum
Logout by revoking the token
Endpoint to get current user
```

AI membantu menghasilkan kerangka controller, namun validasi request, response format, dan integrasi dengan frontend disesuaikan kembali secara manual.

---

## 3. Task Controller

Prompt:

```
Create a Laravel controller for task management with CRUD operations and soft delete support.
```

AI membantu membuat struktur method seperti:

* index
* store
* update
* destroy
* restore

Implementasi query dan logic filtering kemudian disempurnakan manual.

---

## 4. Vue Login Page

Prompt:

```
Create a Vue 3 login page using Composition API with email and password input fields.
```

AI membantu menghasilkan template awal, struktur form, serta contoh handler submit. Integrasi dengan API dan Pinia store ditambahkan manual.

---

## 5. Pinia Authentication Store

Prompt:

```
Create a Pinia store to manage authentication state with login, logout, and user state.
```

AI membantu menghasilkan skeleton store, kemudian disesuaikan untuk token storage, axios interceptor, serta auth guard di router.

---

## 6. API Documentation

Prompt:

```
Generate API documentation for a Laravel task management API including endpoints, request format, and response examples.
```

Output digunakan sebagai draft awal dokumentasi, lalu diperbaiki agar sesuai dengan implementasi sebenarnya.

---

## Parts Developed Fully Manually

Beberapa bagian yang dikembangkan tanpa bantuan AI:

* Database ERD design
* Laravel project setup
* Sanctum authentication integration
* Vue router configuration
* Debugging runtime errors
* PostgreSQL configuration
* Deployment setup
* Bug fixing selama development

---

## Role of AI in This Project

AI digunakan sebagai developer assistant, bukan sebagai generator seluruh sistem.

Penggunaan AI difokuskan pada:

1. Code suggestion
2. Boilerplate generation
3. Error explanation
4. Documentation drafting

Sedangkan bagian berikut tetap dikerjakan manual:

* Arsitektur sistem
* Integrasi backend dan frontend
* Debugging
* Testing
* Deployment

---

## Summary

AI digunakan secara terbatas untuk membantu proses pengembangan aplikasi Task & Project Tracker.

Kontribusi utama AI meliputi:

* Code suggestion
* Boilerplate generation
* Debugging assistance
* Documentation drafting

Seluruh implementasi akhir tetap ditinjau dan disesuaikan oleh developer agar sesuai dengan kebutuhan sistem.
