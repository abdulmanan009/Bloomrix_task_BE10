# Task BE10 — Employee Management System (Core PHP & MySQL)

A database-driven **Employee Management System** built with **Core PHP (MVC architecture)** and **MySQL (PDO)**, featuring user authentication, role-based access control (`admin` vs `user`), department management, employee CRUD, search/filtering, pagination, and web security protections.

---

## Project Structure

```text
Task_BE10/
├── config/
│   └── database.php              # Database connection settings
├── database/
│   └── schema.sql                # Database schema & starter departments
├── public/
│   └── index.php                 # Front controller, PSR-4 autoloader & router
├── src/
│   ├── Core/
│   │   ├── Auth.php              # Session authentication & role authorization
│   │   ├── Controller.php        # Base controller (view rendering, redirects, CSRF)
│   │   ├── Csrf.php              # CSRF token generation & verification
│   │   ├── Database.php          # Reusable PDO singleton connection
│   │   └── Validator.php         # Server-side input validation & sanitization
│   ├── Models/
│   │   ├── Department.php        # Department CRUD & employee count queries
│   │   ├── Employee.php          # Employee CRUD, search, filtering & pagination
│   │   └── User.php              # User registration & lookup
│   └── Controllers/
│       ├── AuthController.php        # Login, registration & logout
│       ├── DepartmentController.php  # Department listing & admin CRUD
│       └── EmployeeController.php    # Employee listing, search, pagination & admin CRUD
├── views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── departments/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   └── employees/
│       ├── index.php
│       ├── create.php
│       └── edit.php
├── task_be10.txt                 # Assignment requirements
└── README.md
```

---

## Features & Requirements Covered

- **Authentication:** User registration and login using `password_hash()` and `password_verify()`, with session regeneration (`session_regenerate_id(true)`) on login.
- **Role-Based Access Control:**
  - **`user` (Regular User):** Can view, search, filter, and paginate employees and view departments.
  - **`admin` (Admin):** Full CRUD access for both **Employees** and **Departments**. Non-admin users are blocked on the server (`403 Forbidden`) if they attempt to access create/edit/delete routes.
- **Employee Management:** Create, read, update, and delete employees linked to departments via `department_id` foreign key.
- **Department Management:** Create, read, update, and delete departments (`ON DELETE RESTRICT` prevents deleting a department that still has employees).
- **Search, Filtering & Pagination:** Search by employee code, name, email, or job title; filter by department; paginate results (`5` records per page using SQL `LIMIT` and `OFFSET`).
- **Security:**
  - **SQL Injection Prevention:** PDO native prepared statements (`PDO::ATTR_EMULATE_PREPARES => false`) for all queries.
  - **XSS Prevention:** Output escaped with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
  - **CSRF Protection:** Token verification (`hash_equals`) on all `POST` forms (login, register, logout, create, edit, delete).
  - **Error Handling:** `PDOException` and unhandled errors logged privately via `error_log()` with safe user-facing messages.

---

## Setup Instructions (XAMPP)

1. **Start Services:** Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. **Create the Database:**
   - Open `http://localhost/phpmyadmin`.
   - Import or run `database/schema.sql` to create `be10_employee_management` (`users`, `departments`, `employees`) along with starter departments.
3. **Configure Database Credentials (if needed):**
   - Edit `config/database.php` (defaults to `127.0.0.1`, port `3306`, database `be10_employee_management`, user `root`, empty password).
4. **Place/Link Project in `htdocs`:**
   - Copy or junction-link `Task_BE10` inside `C:\xampp\htdocs\`.
5. **Open in Browser:**
   - Visit `http://localhost/<your-folder>/Task_BE10/public/index.php`

---

## Testing Admin vs. Regular User Roles

1. Register a new account from the **Register** page (new accounts default to `user` role for security).
2. To test **Admin** features, open `be10_employee_management` → `users` in **phpMyAdmin**, edit a user's `role` column from `user` to `admin`, then log out and log back in.
