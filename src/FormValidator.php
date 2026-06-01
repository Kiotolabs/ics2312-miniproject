<?php

declare(strict_types=1);

/**
 * Author: Declan Munene
 * Reg No: ENE212-0061/2023
 */

namespace App;

class FormValidator
{
    /**
     * Validate a student's name according to the project rules.
     *
     * @param string $name
     *
     * @return string|null
     */
    public function validateName(string $name): ?string
    {
        $name = trim($name);

        if (strlen($name) < 2) {
            return 'Name must contain at least 2 characters.';
        }

        if (!preg_match("/^[a-zA-Z\s'-]+$/", $name)) {
            return 'Name may contain only letters, spaces, apostrophes, and hyphens.';
        }

        return null;
    }

    /**
     * Validate an email address using server-side rules.
     *
     * @param string $email
     *
     * @return string|null
     */
    public function validateEmail(string $email): ?string
    {
        $email = trim($email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Please enter a valid email address.';
        }

        return null;
    }

    /**
     * Validate an age value against the project range requirements.
     *
     * @param int $age
     *
     * @return string|null
     */
    public function validateAge(int $age): ?string
    {
        if ($age < 18) {
            return 'Age must be at least 18.';
        }

        if ($age > 100) {
            return 'Age must not exceed 100.';
        }

        return null;
    }

    /**
     * Validate all required form fields and return an associative error list.
     *
     * @param array<string, mixed> $input
     *
     * @return array<string, string>
     */
    public function validateAll(array $input): array
    {
        $errors = [];

        $name = (string) ($input['name'] ?? '');
        $email = (string) ($input['email'] ?? '');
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