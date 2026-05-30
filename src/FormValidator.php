<?php

declare(strict_types=1);

namespace App;

/**
 * ICS 2371 — Mini-Project: Phase 3 — Form Validation
 *
 * @author     Backyard Scientist
 * @student    ENE212-0071/2023
 * @phase      Phase 3 of 4
 * @unit       ICS 2312
 */

class FormValidator
{
    /**
     * Validate a person's name.
     *
     * Rules:
     * - Must be at least 2 characters long.
     * - May only contain letters (A-Z, a-z), spaces, hyphens, and apostrophes.
     *
     * @param string $name The submitted name value.
     * @return string|null null if valid; an error message string if invalid.
     */
    public function validateName(string $name): ?string
    {
        $name = trim($name);

        if (strlen($name) < 2) {
            return 'Name must be at least 2 characters long.';
        }

        if (!preg_match("/^[A-Za-z\s'\-]+$/", $name)) {
            return 'Name contains invalid characters. Only letters, spaces, hyphens, and apostrophes are allowed.';
        }

        return null;
    }

    /**
     * Validate an email address.
     *
     * Uses PHP's built-in FILTER_VALIDATE_EMAIL which checks RFC-compliant format.
     *
     * @param string $email The submitted email value.
     * @return string|null  null if valid; an error message string if invalid.
     */
    public function validateEmail(string $email): ?string
    {
        $email = trim($email);

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Please enter a valid email address.';
        }

        return null;
    }

    /**
     * Validate an age value.
     *
     * Rules:
     * - Must be an integer between 18 and 100 (inclusive).
     *
     * @param int $age The submitted age value (already cast to int).
     * @return string|null null if valid; an error message string if invalid.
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
     * Validate all fields at once.
     *
     * Runs validateName(), validateEmail(), and validateAge() on the
     * corresponding keys in $input and collects any error messages.
     *
     * @param array $input Associative array with keys 'name', 'email', 'age'.
     *                     'age' should be an integer or numeric string.
     * @return array       Associative array of field => error message for each
     *                     invalid field. Empty array means all fields are valid.
     */
    public function validateAll(array $input): array
    {
        $errors = [];

        $nameError = $this->validateName((string)($input['name'] ?? ''));
        if ($nameError !== null) {
            $errors['name'] = $nameError;
        }

        $emailError = $this->validateEmail((string)($input['email'] ?? ''));
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        $ageError = $this->validateAge((int)($input['age'] ?? 0));
        if ($ageError !== null) {
            $errors['age'] = $ageError;
        }

        return $errors;
    }
}