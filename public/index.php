<?php

declare(strict_types=1);

// Core PHP PSR-4 Autoloader for App\* -> src/*
spl_autoload_register(function (string $class): void {
    $prefix  = 'App\\';
    $baseDir = dirname(__DIR__) . '/src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Controllers\AuthController;
use App\Controllers\DepartmentController;
use App\Controllers\EmployeeController;
use App\Core\Auth;

Auth::startSession();

$route  = $_GET['route'] ?? (Auth::check() ? 'employees' : 'login');
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($route) {
        case 'login':
            $controller = new AuthController();
            $method === 'POST' ? $controller->login() : $controller->showLogin();
            break;

        case 'register':
            $controller = new AuthController();
            $method === 'POST' ? $controller->register() : $controller->showRegister();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        case 'employees':
            (new EmployeeController())->index();
            break;

        case 'employees_create':
            (new EmployeeController())->create();
            break;

        case 'employees_edit':
            (new EmployeeController())->edit();
            break;

        case 'employees_delete':
            (new EmployeeController())->delete();
            break;

        case 'departments':
            (new DepartmentController())->index();
            break;

        case 'departments_create':
            (new DepartmentController())->create();
            break;

        case 'departments_edit':
            (new DepartmentController())->edit();
            break;

        case 'departments_delete':
            (new DepartmentController())->delete();
            break;

        default:
            http_response_code(404);
            echo '<h1>404 - Page Not Found</h1>';
            echo '<p><a href="index.php">Go Home</a></p>';
            break;
    }
} catch (\Throwable $e) {
    error_log('[BE10 Unhandled Error] ' . $e->getMessage());
    http_response_code(500);
    echo '<h1>Something went wrong</h1><p>Please try again later.</p>';
}