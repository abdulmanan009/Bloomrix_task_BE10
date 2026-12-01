<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Validator;
use App\Models\User;

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('employees');
        }

        $this->view('auth/login', [
            'pageTitle' => 'Login',
            'errors'    => [],
            'old'       => [],
        ]);
    }

    public function login(): void
    {
        $this->verifyCsrfOrRedirect('login');

        $email    = Validator::sanitize($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $validator = new Validator();
        $validator->email('email', $email);
        $validator->required('password', $password, 'Password');

        if (!$validator->passes()) {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'errors'    => $validator->errors(),
                'old'       => ['email' => $email],
            ]);
            return;
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', [
                'pageTitle' => 'Login',
                'errors'    => ['general' => 'Invalid email or password.'],
                'old'       => ['email' => $email],
            ]);
            return;
        }

        Auth::login($user);
        $this->setFlash('success', 'Welcome back, ' . $user['name'] . '!');
        $this->redirect('employees');
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect('employees');
        }

        $this->view('auth/register', [
            'pageTitle' => 'Register',
            'errors'    => [],
            'old'       => [],
        ]);
    }

    public function register(): void
    {
        $this->verifyCsrfOrRedirect('register');

        $name            = Validator::sanitize($_POST['name'] ?? '');
        $email           = Validator::sanitize($_POST['email'] ?? '');
        $password        = (string) ($_POST['password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        $validator = new Validator();
        $validator->required('name', $name, 'Full Name');
        $validator->minLength('name', $name, 2, 'Full Name');
        $validator->email('email', $email);
        $validator->required('password', $password, 'Password');
        $validator->minLength('password', $password, 6, 'Password');

        if ($password !== $confirmPassword) {
            $validator->addError('confirm_password', 'Passwords do not match.');
        }

        if (!$validator->passes()) {
            $this->view('auth/register', [
                'pageTitle' => 'Register',
                'errors'    => $validator->errors(),
                'old'       => ['name' => $name, 'email' => $email],
            ]);
            return;
        }

        // New registrations always start as regular 'user' for security
        $result = $this->userModel->create($name, $email, $password, 'user');

        if (!$result['success']) {
            $this->view('auth/register', [
                'pageTitle' => 'Register',
                'errors'    => ['general' => $result['error']],
                'old'       => ['name' => $name, 'email' => $email],
            ]);
            return;
        }

        $this->setFlash('success', 'Registration successful! Please log in.');
        $this->redirect('login');
    }

    public function logout(): void
    {
        $this->verifyCsrfOrRedirect('employees');
        Auth::logout();
        $this->setFlash('success', 'You have been logged out.');
        $this->redirect('login');
    }
}