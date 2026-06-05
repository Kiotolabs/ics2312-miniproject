<?php

declare(strict_types=1);

namespace App;

class FormValidator
{
    /**
     * Validate a student's name according to the project rules.
     *
     * A valid name should contain at least 2 visible characters after trimming and should
     * contain alphabetic characters, spaces, apostrophes, or hyphens only. Return null
     * when the value is valid, otherwise return a human-readable error message.
     *
     * @param string $name Raw name input from the form.
     *
     * @return string|null Null when valid, otherwise an error message.
     */
    public function validateName(string $name): ?string
    {
        $trimmedName = trim($name);

        if (mb_strlen($trimmedName) < 2) {
            return 'Name must be at least 2 characters long.';
        }

        if (!preg_match('/^[a-zA-Z\s\'-]+$/', $trimmedName)) {
            return 'Name contains invalid characters.';
        }

        return null;
    }

    /**
     * Validate an email address using server-side rules.
     *
     * The implementation should reject malformed email addresses and return a clear error
     * message. Return null for a valid email address.
     *
     * @param string $email Raw email input from the form.
     *
     * @return string|null Null when valid, otherwise an error message.
     */
    public function validateEmail(string $email): ?string
    {
        $trimmedEmail = trim($email);

        if (filter_var($trimmedEmail, FILTER_VALIDATE_EMAIL) === false) {
            return 'Invalid email address format.';
        }

        return null;
    }

    /**
     * Validate an age value against the project range requirements.
     *
     * A valid age must be between 18 and 100 inclusive. Return null when the value is
     * accepted, otherwise return a human-readable error message.
     *
     * @param int $age Student age from the form submission.
     *
     * @return string|null Null when valid, otherwise an error message.
     */
    public function validateAge(int $age): ?string
    {
        if ($age < 18) {
            return 'Age must be at least 18.';
        }

        if ($age > 100) {
            return 'Age cannot be greater than 100.';
        }

        return null;
    }

    /**
     * Validate all required form fields and return an associative error list.
     *
     * The implementation should validate at least the `name`, `email`, and `age` fields.
     * Return an empty array when all fields are valid. When one or more fields fail
     * validation, return an associative array where the keys are field names and the
     * values are the related error messages.
     *
     * @param array<string, mixed> $input Submitted form data.
     *
     * @return array<string, string> Associative array of validation errors.
     */
    public function validateAll(array $input): array
    {
        $errors = [];
        
        if (!isset($input['name'])) {
            $errors['name'] = 'Name is required.';
        } else {
            $nameError = $this->validateName((string)$input['name']);
            if ($nameError !== null) {
                $errors['name'] = $nameError;
            }
        }

        if (!isset($input['email'])) {
            $errors['email'] = 'Email is required.';
        } else {
            $emailError = $this->validateEmail((string)$input['email']);
            if ($emailError !== null) {
                $errors['email'] = $emailError;
            }
        }

        if (!isset($input['age'])) {
            $errors['age'] = 'Age is required.';
        } else {
            $ageError = $this->validateAge((int)$input['age']);
            if ($ageError !== null) {
                $errors['age'] = $ageError;
            }
        }

        return $errors;
    }
}