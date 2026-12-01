<?php

namespace App\Core;

class Controller
{
    protected function view(string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $baseViews = dirname(__DIR__, 2) . '/views';
        require $baseViews . '/layouts/header.php';
        require $baseViews . '/' . $viewPath . '.php';
        require $baseViews . '/layouts/footer.php';
    }

    protected function redirect(string $route, array $params = []): void
    {
        $query = http_build_query(array_merge(['route' => $route], $params));
        header('Location: index.php?' . $query);
        exit;
    }

    protected function setFlash(string $type, string $message): void
    {
        Auth::startSession();
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    protected function verifyCsrfOrRedirect(string $fallbackRoute): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            $this->setFlash('error', 'Invalid security token. Please try again.');
            $this->redirect($fallbackRoute);
        }
    }
}