<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;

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
        $name = trim($name);
        if (strlen($name) < 2) {
            return 'Name must contain at least 2 characters.';
        }

        if (!preg_match("/^[a-zA-Z '\-]+$/", $name)) {
            return 'Name may only include letters, spaces, apostrophes, and hyphens.';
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
        $email = trim($email);
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Please provide a valid email address.';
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
            return 'Age must not exceed 100.';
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

        $name = isset($input['name']) ? (string) $input['name'] : '';
        $email = isset($input['email']) ? (string) $input['email'] : '';
        $ageValue = $input['age'] ?? null;

        $nameError = $this->validateName($name);
        if ($nameError !== null) {
            $errors['name'] = $nameError;
        }

        $emailError = $this->validateEmail($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        if ($ageValue === null) {
            $errors['age'] = 'Age is required.';
        } else {
            $age = filter_var($ageValue, FILTER_VALIDATE_INT);
            if ($age === false) {
                $errors['age'] = 'Age must be a valid integer.';
            } else {
                $ageError = $this->validateAge($age);
                if ($ageError !== null) {
                    $errors['age'] = $ageError;
                }
            }
        }

        return $errors;
    }
}
