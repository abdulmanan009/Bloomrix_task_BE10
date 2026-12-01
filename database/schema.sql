CREATE DATABASE IF NOT EXISTS be10_employee_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE be10_employee_management;

-- 1. Users table (Authentication & Role-Based Access)
CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(120) NOT NULL,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Departments table
CREATE TABLE IF NOT EXISTS departments (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(80)  NOT NULL,
    code        VARCHAR(20)  NOT NULL,
    description TEXT         NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_departments_name (name),
    UNIQUE KEY uq_departments_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Employees table (Linked to departments via department_id)
CREATE TABLE IF NOT EXISTS employees (
    id            INT UNSIGNED   NOT NULL AUTO_INCREMENT,
    department_id INT UNSIGNED   NOT NULL,
    employee_code VARCHAR(20)    NOT NULL,
    full_name     VARCHAR(100)   NOT NULL,
    email         VARCHAR(120)   NOT NULL,
    phone         VARCHAR(20)    NULL DEFAULT NULL,
    job_title     VARCHAR(80)    NOT NULL,
    salary        DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    hire_date     DATE           NOT NULL,
    created_at    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    UNIQUE KEY uq_employees_code (employee_code),
    UNIQUE KEY uq_employees_email (email),
    INDEX idx_employees_name (full_name),
    INDEX idx_employees_department (department_id),

    CONSTRAINT fk_employees_department
        FOREIGN KEY (department_id) REFERENCES departments (id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Starter Departments (so you can add employees immediately)
INSERT INTO departments (name, code, description) VALUES
    ('Information Technology', 'IT', 'Software engineering and infrastructure'),
    ('Human Resources', 'HR', 'Recruitment, payroll, and employee relations'),
    ('Finance', 'FIN', 'Accounting, budgeting, and audits'),
    ('Marketing', 'MKT', 'Brand, growth, and digital campaigns');