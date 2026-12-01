<?php

namespace App\Core;

class Csrf
{
    public static function token(): string
    {
        Auth::startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        $token = htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="csrf_token" value="' . $token . '">';
    }

    public static function verify(?string $submittedToken): bool
    {
        Auth::startSession();

        if (empty($_SESSION['csrf_token']) || empty($submittedToken)) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $submittedToken);
    }
}