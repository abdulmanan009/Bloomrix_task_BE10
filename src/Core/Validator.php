<?php

namespace App\Core;

use DateTime;

class Validator
{
    private array $errors = [];

    public static function sanitize(?string $value): string
    {
        return trim((string) $value);
    }

    public function required(string $field, ?string $value, string $label): void
    {
        if (trim((string) $value) === '') {
            $this->errors[$field] = "{$label} is required.";
        }
    }

    public function email(string $field, ?string $value, string $label = 'Email'): void
    {
        $value = trim((string) $value);
        if ($value === '') {
            $this->errors[$field] = "{$label} is required.";
        } elseif (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "Please enter a valid {$label}.";
        }
    }

    public function minLength(string $field, ?string $value, int $min, string $label): void
    {
        if (strlen(trim((string) $value)) < $min) {
            $this->errors[$field] = "{$label} must be at least {$min} characters.";
        }
    }

    public function maxLength(string $field, ?string $value, int $max, string $label): void
    {
        if (strlen(trim((string) $value)) > $max) {
            $this->errors[$field] = "{$label} must not exceed {$max} characters.";
        }
    }

    public function positiveNumber(string $field, ?string $value, string $label): void
    {
        if (!is_numeric($value) || (float) $value < 0) {
            $this->errors[$field] = "{$label} must be a valid non-negative number.";
        }
    }

    public function date(string $field, ?string $value, string $label = 'Date'): void
    {
        $value = trim((string) $value);
        $d = DateTime::createFromFormat('Y-m-d', $value);
        if (!$d || $d->format('Y-m-d') !== $value) {
            $this->errors[$field] = "{$label} must be a valid date (YYYY-MM-DD).";
        }
    }

    public function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}