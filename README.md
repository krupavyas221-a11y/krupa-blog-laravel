# Blog Post Management API

This is a RESTful Blog Post Management API(CRUD) using Laravel.

---

## Requirements

* PHP >= 8.1
* Composer
* MySQL / MariaDB
* Laravel 11

---

## Setup Instructions

### 1. Clone the repository

```bash
git clone <repository-url>
cd krupa-blog-laravel
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment file

Copy the example environment file.

```bash
cp .env.example .env
```

Update database configuration inside `.env` file.

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=krupa_blog_db
DB_USERNAME=root
DB_PASSWORD=
```

---

### 4. Generate application key

```bash
php artisan key:generate
```

---

### 5. Run database migrations

```bash
php artisan migrate
```

### 6. Start the development server

```bash
php artisan serve
```

API will run at:

```
http://127.0.0.1:8000
```

---

# Database Schema

Table: `posts`

| Column       | Type                    | Description             |
| ------------ | ----------------------- | ----------------------- |
| id           | bigint                  | Primary Key             |
| title        | string                  | Post title              |
| slug         | string (unique)         | URL-friendly identifier |
| content      | text                    | Blog content            |
| status       | enum (draft, published) | Post status             |
| published_at | datetime                | Publish date            |
| views        | integer                 | View counter            |
| created_at   | timestamp               | Record creation         |
| updated_at   | timestamp               | Record update           |

---

# API Endpoints

Base URL:

```
http://127.0.0.1:8000/api
```

---

## 1. List All Posts

GET `/posts`

Description: Retrieve all blog posts.

Response:

```json
{
 "status": true,
 "data": []
}
```

---

## 2. Create Post

POST `/posts`

Request Body:

```json
{
 "title": "Laravel Blog API",
 "slug": "laravel-blog-api",
 "content": "This is a sample blog post.",
 "status": "published",
 "published_at": "2026-03-12 10:00:00"
}
```

Response:

```json
{
 "status": true,
 "message": "Post created successfully",
 "data": {}
}
```

---

## 3. View Single Post

GET `/posts/{id}`

Description: Retrieve a specific blog post by ID.

When this endpoint is called, the **views counter is automatically incremented by 1**.

---

## 4. Update Post

PUT `/posts/{id}`

Request Body:

```json
{
 "title": "Updated Title",
 "slug": "updated-title",
 "content": "Updated blog content",
 "status": "draft"
}
```

---

## 5. Delete Post

DELETE `/posts/{id}`

Description: Delete a blog post.

Response:

```json
{
 "status": true,
 "message": "Post deleted successfully"
}
```

---

# Validation Rules

The API uses **Form Request Validation** for validating input data.

Validation rules include:

* `title` → required, string, max 255
* `slug` → required, unique
* `content` → required
* `status` → must be `draft` or `published`
* `published_at` → nullable datetime

---

# Assumptions

1. The API does not include authentication.
2. The `slug` field must be unique.
3. The `views` column increments each time a post is viewed.
4. The API returns JSON responses for all endpoints.
5. Only basic CRUD functionality is implemented.

---

# Technologies Used

* Laravel
* Eloquent ORM
* MySQL
* RESTful API architecture

---

# Author

Developer: Krupa Vyas
Project: Blog Post CRUD API
