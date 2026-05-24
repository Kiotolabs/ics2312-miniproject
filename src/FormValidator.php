<?php

declare(strict_types=1);

namespace App;

class FormValidator
{
    /**
     * Validate a student's name according to the project rules.
     */
    public function validateName(string $name): ?string
    {
        $name = trim($name);
        
        if (strlen($name) < 2) {
            return 'Name must be at least 2 characters long.';
        }
        
        // Allow letters, spaces, apostrophes, and hyphens only
        if (!preg_match('/^[a-zA-Z\s\'-]+$/', $name)) {
            return 'Name contains invalid characters.';
        }
        
        return null;
    }

    /**
     * Validate an email address using server-side rules.
     */
    public function validateEmail(string $email): ?string
    {
        $email = trim($email);
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Invalid email address.';
        }
        
        return null;
    }

    /**
     * Validate an age value against the project range requirements.
     */
    public function validateAge(int $age): ?string
    {
        if ($age < 18) {
            return 'Age must be 18 or older.';
        }
        
        if ($age > 100) {
            return 'Age must be 100 or younger.';
        }
        
        return null;
    }

    /**
     * Validate all required form fields and return an associative error list.
     */
    public function validateAll(array $input): array
    {
        $errors = [];

        // Extract fields safely, providing defaults if missing
        $name = isset($input['name']) ? (string) $input['name'] : '';
        $email = isset($input['email']) ? (string) $input['email'] : '';
        $age = isset($input['age']) ? (int) $input['age'] : 0;

        $nameError = $this->validateName($name);
        if ($nameError !== null) {
            $errors['name'] = $nameError;
        }

        $emailError = $this->validateEmail($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        $ageError = $this->validateAge($age);
        if ($ageError !== null) {
            $errors['age'] = $ageError;
        }

        return $errors;
    }
}
