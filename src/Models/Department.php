<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use PDOException;

class Department
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT d.id, d.name, d.code, d.description, d.created_at,
                    COUNT(e.id) AS employee_count
             FROM departments d
             LEFT JOIN employees e ON e.department_id = d.id
             GROUP BY d.id, d.name, d.code, d.description, d.created_at
             ORDER BY d.name ASC'
        );
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, code, description
             FROM departments
             WHERE id = :id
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
                'INSERT INTO departments (name, code, description)
                 VALUES (:name, :code, :description)'
            );
            $stmt->execute([
                ':name'        => $data['name'],
                ':code'        => strtoupper($data['code']),
                ':description' => $data['description'] !== '' ? $data['description'] : null,
            ]);

            return ['success' => true];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['success' => false, 'error' => 'Department name or code already exists.'];
            }

            error_log('[Department::create] ' . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to create department.'];
        }
    }

    public function update(int $id, array $data): array
    {
        try {
            $stmt = $this->pdo->prepare(
                'UPDATE departments
                 SET name = :name, code = :code, description = :description
                 WHERE id = :id'
            );
            $stmt->execute([
                ':name'        => $data['name'],
                ':code'        => strtoupper($data['code']),
                ':description' => $data['description'] !== '' ? $data['description'] : null,
                ':id'          => $id,
            ]);

            return ['success' => true];
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                return ['success' => false, 'error' => 'Department name or code is already in use.'];
            }

            error_log('[Department::update] ' . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to update department.'];
        }
    }

    public function delete(int $id): array
    {
        try {
            $stmt = $this->pdo->prepare('DELETE FROM departments WHERE id = :id');
            $stmt->execute([':id' => $id]);

            return ['success' => true];
        } catch (PDOException $e) {
            // Foreign key constraint (ON DELETE RESTRICT) triggers code 23000
            if ($e->getCode() === '23000') {
                return ['success' => false, 'error' => 'Cannot delete this department because employees are assigned to it.'];
            }

            error_log('[Department::delete] ' . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to delete department.'];
        }
    }
}