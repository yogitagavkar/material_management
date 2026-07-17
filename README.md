# Material Management System

## Overview

This project is developed using Laravel 12 and MySQL.

The application allows users to

- Manage Categories
- Manage Materials
- Record Material Inward/Outward
- View Current Material Balance

---

## Technologies

- PHP 8.3
- Laravel 12
- Bootstrap 5
- MySQL

---

## Installation

```bash
git clone https://github.com/your-name/material-management.git

cd material-management

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate --seed

php artisan serve
```

---

## Features

- Category CRUD
- Material CRUD
- Soft Delete
- Inward / Outward Transactions
- Dynamic Dropdown using AJAX
- Current Balance Calculation

---

## Folder Structure

```
app
    Models
    Services
    Repositories
    Http

resources/views

routes

database

tests
```

---

## Current Balance Formula

```
Current Balance

=

Opening Balance

+

SUM(All Transactions)
```

---

## Time Taken

Approximately **3 Hours**

---

## Future Improvements

- Authentication
- Pagination
- Search
- Export Excel
- Dashboard