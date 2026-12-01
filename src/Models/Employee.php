<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use PDOException;

class Employee
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function countFiltered(?string $search = null, ?int $departmentId = null): int
    {
        [$whereSql, $params] = $this->buildFilter($search, $departmentId);

        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM employees e {$whereSql}"
        );
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function getPaginated(?string $search, ?int $departmentId, int $limit, int $offset): array
    {
        [$whereSql, $params] = $this->buildFilter($search, $departmentId);

        $sql = "SELECT e.id, e.department_id, e.employee_code, e.full_name,
                       e.email, e.phone, e.job_title, e.salary, e.hire_date,
                       d.name AS department_name, d.code AS department_code
                FROM employees e
                INNER JOIN departments d ON d.id = e.department_id
                {$whereSql}
                ORDER BY e.id DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT e.*, d.name AS department_name
             FROM employees e
             INNER JOIN departments d ON d.id = e.department_id
             WHERE e.id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(array $data): array
    {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO employees
                    (department_id, employee_code, full_name, email, phone, job_title, salary, hire_date)
                 VALUES
                    (:department_id, :employee_code, :full_name, :email, :phone, :job_title, :salary, :hire_date)'
            );
            $stmt->execute([
                ':department_id' => (int) $data['department_id'],
                ':employee_code' => strtoupper($data['employee_code']),
                ':full_name'     => $data['full_name'],
                ':email'         => $data['email'],
                ':phone'         => $data['phone'] !== '' ? $data['phone'] : null,
                ':job_title'     => $data['job_title'],
                ':salary'        => $data['salary'],
                ':hire_date'     => $data['hire_date'],
            ]);

            return ['success' => true];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['success' => false, 'error' => 'Employee code, email, or department is invalid / already exists.'];
            }

            error_log('[Employee::create] ' . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to create employee.'];
        }
    }

    public function update(int $id, array $data): array
    {
        try {
            $stmt = $this->pdo->prepare(
                'UPDATE employees
                 SET department_id = :department_id,
                     employee_code = :employee_code,
                     full_name     = :full_name,
                     email         = :email,
                     phone         = :phone,
                     job_title     = :job_title,
                     salary        = :salary,
                     hire_date     = :hire_date
                 WHERE id = :id'
            );
            $stmt->execute([
                ':department_id' => (int) $data['department_id'],
                ':employee_code' => strtoupper($data['employee_code']),
                ':full_name'     => $data['full_name'],
                ':email'         => $data['email'],
                ':phone'         => $data['phone'] !== '' ? $data['phone'] : null,
                ':job_title'     => $data['job_title'],
                ':salary'        => $data['salary'],
                ':hire_date'     => $data['hire_date'],
                ':id'            => $id,
            ]);

            return ['success' => true];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['success' => false, 'error' => 'Employee code or email already belongs to another employee.'];
            }

            error_log('[Employee::update] ' . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to update employee.'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM employees WHERE id = :id');
            $stmt->execute([':id' => $id]);

            return ['success' => true];
        } catch (PDOException $e) {
            error_log('[Employee::delete] ' . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to delete employee.'];
        }
    }

    private function buildFilter(?string $search, ?int $departmentId): array
    {
        $conditions = [];
        $params     = [];

        $search = trim((string) $search);
        if ($search !== '') {
            $conditions[] = '(e.full_name LIKE :q1 OR e.email LIKE :q2 OR e.employee_code LIKE :q3 OR e.job_title LIKE :q4)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        if ($departmentId !== null && $departmentId > 0) {
            $conditions[] = 'e.department_id = :dept_id';
            $params[':dept_id'] = $departmentId;
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        return [$whereSql, $params];
    }
}