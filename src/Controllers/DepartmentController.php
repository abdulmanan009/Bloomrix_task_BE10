<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\Department;

class DepartmentController extends Controller
{
    private Department $departmentModel;

    public function __construct()
    {
        $this->departmentModel = new Department();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $departments = $this->departmentModel->getAll();

        $this->view('departments/index', [
            'pageTitle'   => 'Departments',
            'departments' => $departments,
        ]);
    }

    public function create(): void
    {
        Auth::requireAdmin();

        $errors = [];
        $old    = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrfOrRedirect('departments');

            $old = [
                'name'        => Validator::sanitize($_POST['name'] ?? ''),
                'code'        => Validator::sanitize($_POST['code'] ?? ''),
                'description' => Validator::sanitize($_POST['description'] ?? ''),
            ];

            $errors = $this->validateDepartment($old);

            if (empty($errors)) {
                $result = $this->departmentModel->create($old);
                if ($result['success']) {
                    $this->setFlash('success', 'Department created successfully.');
                    $this->redirect('departments');
                }
                $errors['general'] = $result['error'];
            }
        }

        $this->view('departments/create', [
            'pageTitle' => 'Add Department',
            'errors'    => $errors,
            'old'       => $old,
        ]);
    }

    public function edit(): void
    {
        Auth::requireAdmin();

        $id         = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $department = $this->departmentModel->findById($id);

        if (!$department) {
            $this->setFlash('error', 'Department not found.');
            $this->redirect('departments');
        }

        $errors = [];
        $old    = $department;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrfOrRedirect('departments');

            $old = [
                'name'        => Validator::sanitize($_POST['name'] ?? ''),
                'code'        => Validator::sanitize($_POST['code'] ?? ''),
                'description' => Validator::sanitize($_POST['description'] ?? ''),
            ];

            $errors = $this->validateDepartment($old);

            if (empty($errors)) {
                $result = $this->departmentModel->update($id, $old);
                if ($result['success']) {
                    $this->setFlash('success', 'Department updated successfully.');
                    $this->redirect('departments');
                }
                $errors['general'] = $result['error'];
            }
        }

        $this->view('departments/edit', [
            'pageTitle'    => 'Edit Department',
            'departmentId' => $id,
            'errors'       => $errors,
            'old'          => $old,
        ]);
    }

    public function delete(): void
    {
        Auth::requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('departments');
        }

        $this->verifyCsrfOrRedirect('departments');

        $id     = (int) ($_POST['id'] ?? 0);
        $result = $this->departmentModel->delete($id);

        if ($result['success']) {
            $this->setFlash('success', 'Department deleted successfully.');
        } else {
            $this->setFlash('error', $result['error']);
        }

        $this->redirect('departments');
    }

    private function validateDepartment(array $data): array
    {
        $v = new Validator();
        $v->required('name', $data['name'], 'Department Name');
        $v->maxLength('name', $data['name'], 80, 'Department Name');
        $v->required('code', $data['code'], 'Department Code');
        $v->maxLength('code', $data['code'], 20, 'Department Code');

        return $v->errors();
    }
}