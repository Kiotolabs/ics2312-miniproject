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
        // Trim surrounding whitespace before checking length.
        $trimmedName = trim($name);

        // Reject names shorter than 2 characters.
        if (strlen($trimmedName) < 2) {
            return "Name must be at least 2 characters long.";
        }

        // Reject names that contain digits or unsupported symbols.
        // This regex ensures only letters (a-z, A-Z), spaces (\s), apostrophes ('), and hyphens (-) are allowed.
        if (!preg_match("/^[a-zA-Z\s'-]+$/", $trimmedName)) {
            return "Name can only contain letters, spaces, apostrophes, and hyphens.";
        }

        // Return null when the name satisfies all rules.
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
        // Trim the email string before validation.
        $trimmedEmail = trim($email);

        // Use a dependable validation approach such as filter_var().
        if (!filter_var($trimmedEmail, FILTER_VALIDATE_EMAIL)) {
            // Return an error message when the address is malformed.
            return "Invalid email address format.";
        }

        // Return null for valid email addresses.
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
        // Check whether the age is below the minimum allowed value of 18.
        if ($age < 18) {
            return "Age must be at least 18.";
        }

        // Check whether the age is above the maximum allowed value of 100.
        if ($age > 100) {
            return "Age cannot be greater than 100.";
        }

        // Return null if the age falls within the inclusive valid range.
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

        // Extract the required fields from the input array safely, using defaults if keys are missing.
        $name = isset($input['name']) ? (string)$input['name'] : '';
        $email = isset($input['email']) ? (string)$input['email'] : '';
        
        // If age is missing or non-numeric, default to 0 so it fails the age range check cleanly.
        $age = isset($input['age']) && is_numeric($input['age']) ? (int)$input['age'] : 0;

        // Call validateName() and add to errors if failing
        $nameError = $this->validateName($name);
        if ($nameError !== null) {
            $errors['name'] = $nameError;
        }

        // Call validateEmail() and add to errors if failing
        $emailError = $this->validateEmail($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        // Call validateAge() and add to errors if failing
        $ageError = $this->validateAge($age);
        if ($ageError !== null) {
            $errors['age'] = $ageError;
        }

        // Return an empty array when all validations pass, or the populated error map.
        return $errors;
    }
}