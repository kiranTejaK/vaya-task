# Vaya PHP Task

This is a time-boxed PHP + MySQL implementation based on the given assignment.

The focus was on completing secure authentication correctly and starting the product module within the 4-hour limit.

---

## Implemented

### Task 1: User Login

- User login using PHP & MySQL
- Secure password handling (`password_hash` / `password_verify`)
- PDO prepared statements
- Session-based authentication
- Logout functionality
- Protected routes

---

## Partially Implemented

### Task 2: Product Management

- Product list page (protected)
- Empty state displayed (`No products found`)
- Navigation added to start **Add Product** flow

Full CRUD operations, image upload, and AJAX were not completed within the given time constraint.

---

## Tech Stack

- PHP
- MySQL
- PDO
- HTML (minimal)

---

## Project Structure

vaya-task/
├── auth/
│ ├── login.php
│ └── logout.php
├── config/
│ └── db.php
├── products/
│ ├── list.php
│ └── add.php
└── uploads/

---

## How to Run

```bash
php -S localhost:8000

http://localhost:8000/auth/login.php
```
