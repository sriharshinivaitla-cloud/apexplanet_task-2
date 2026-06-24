# Task 2: Basic CRUD Application - ApexPlanet

## Objective
A simple, database-driven PHP web application implementing user authentication and core CRUD (Create, Read, Update, Delete) operations for a blogging platform.

## Technical Environment
- **Server:** XAMPP (Apache)
- **Database Engine:** MySQL / MariaDB (Running on Custom Port: `3307`)
- **Backend Language:** PHP 8.2+
- **Database Connection:** PDO (PHP Data Objects)

## Database Schema Documentation
Database Name: `blog`

### 1. Table: `users`
Used for handling user authentication and secure account registrations.
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `username` (VARCHAR(50), UNIQUE, NOT NULL)
- `password` (VARCHAR(255), NOT NULL) - *Stored securely via PASSWORD_BCRYPT hashing*

### 2. Table: `posts`
Used for managing the blog content entries.
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `title` (VARCHAR(255), NOT NULL)
- `content` (TEXT, NOT NULL)
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
-