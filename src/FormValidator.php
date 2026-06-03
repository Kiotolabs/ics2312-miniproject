<?php

class FormValidator
{
    /**
     * Validate name field
     * 
     * @param string $name Name to validate
     * @return string|null Error message if invalid, null if valid
     */
    public function validateName(string $name): ?string
    {
        $trimmed = trim($name);

        if (strlen($trimmed) < 2) {
            return "Name must be at least 2 characters long.";
        }

        if (strlen($trimmed) > 100) {
            return "Name must not exceed 100 characters.";
        }

        // Letters, spaces, hyphens, apostrophes only
        if (!preg_match("/^[A-Za-z\s'-]+$/", $trimmed)) {
            return "Name must contain only letters, spaces, hyphens, and apostrophes.";
        }

        return null;
    }

    /**
     * Validate email field
     * 
     * @param string $email Email to validate
     * @return string|null Error message if invalid, null if valid
     */
    public function validateEmail(string $email): ?string
    {
        $trimmed = trim($email);

        if (empty($trimmed)) {
            return "Email address is required.";
        }

        if (!filter_var($trimmed, FILTER_VALIDATE_EMAIL)) {
            return "Please enter a valid email address (e.g., name@example.com).";
        }

        return null;
    }

    /**
     * Validate age field
     * 
     * @param int $age Age to validate
     * @return string|null Error message if invalid, null if valid
     */
    public function validateAge(int $age): ?string
    {
        if ($age < 18) {
            return "You must be at least 18 years old to register.";
        }

        if ($age > 100) {
            return "Age cannot exceed 100 years.";
        }

        return null;
    }

    /**
     * Validate all form fields
     * 
     * @param array $input Associative array with 'name', 'email', 'age' keys
     * @return array Array of error messages for invalid fields, empty if all valid
     */
    public function validateAll(array $input): array
    {
        $errors = [];

        // Validate name
        $name = $input['name'] ?? '';
        $nameError = $this->validateName($name);
        if ($nameError !== null) {
            $errors['name'] = $nameError;
        }

        // Validate email
        $email = $input['email'] ?? '';
        $emailError = $this->validateEmail($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        // Validate age
        $age = isset($input['age']) ? (int)$input['age'] : 0;
        $ageError = $this->validateAge($age);
        if ($ageError !== null) {
            $errors['age'] = $ageError;
        }

        return $errors;
    }
}
