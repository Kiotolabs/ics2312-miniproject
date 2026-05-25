<?php

declare(strict_types=1);

/**
 * Students must build a registration form on this page.
 *
 * Required behavior:
 * 1. Display an HTML form that collects at least name, email, and age.
 * 2. Use the POST method and submit to process.php.
 * 3. Preserve submitted values where appropriate after validation errors.
 * 4. Show user-friendly validation feedback near the relevant fields.
 * 5. Keep presentation markup in this file and business validation logic in src/FormValidator.php.
 */

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\FormValidator;

$old = [
    'name' => '',
    'email' => '',
    'age' => '',
];
$errors = [];

// Handle inline verification to seamlessly preserve input data and display user-friendly feedback near fields
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new FormValidator();

    // Save old data securely to redistribute to values
    $old['name'] = $_POST['name'] ?? '';
    $old['email'] = $_POST['email'] ?? '';
    $old['age'] = $_POST['age'] ?? '';

    // Validate using our Phase 3 Business Logic Component
    $errors = $validator->validateAll($_POST);

    // If there are absolutely no validation errors, forward completely to process.php
    if (empty($errors)) {
        // We use a clean server side include to handle successful confirmation summary processing
        require_once 'process.php';
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px 20px;
            color: #333;
        }

        .form-container {
            max-width: 450px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        h1 {
            margin-top: 0;
            font-size: 24px;
            color: #2c3e50;
            border-bottom: 2px solid #eef2f3;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 15px;
            transition: border-color 0.2s;
        }

        input:focus {
            border-color: #3498db;
            outline: none;
        }

        input.input-error {
            border-color: #e74c3c;
            background-color: #fdf2f2;
        }

        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin: 6px 0 0 0;
            font-weight: 500;
        }

        .submit-btn {
            width: 100%;
            background-color: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <h1>Student Registration</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert-danger">
                <strong>Notice:</strong> Please fix the errors indicated below.
            </div>
        <?php endif; ?>

        <form action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">

            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="<?= isset($errors['name']) ? 'input-error' : '' ?>"
                    value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="e.g. Grace Wanjiku">
                <?php if (isset($errors['name'])): ?>
                    <p class="error-message">⚠ <?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="text"
                    id="email"
                    name="email"
                    class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                    value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="name@students.jkuat.ac.ke">
                <?php if (isset($errors['email'])): ?>
                    <p class="error-message">⚠ <?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="age">Age</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    class="<?= isset($errors['age']) ? 'input-error' : '' ?>"
                    value="<?= htmlspecialchars((string)$old['age'], ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Minimum 18">
                <?php if (isset($errors['age'])): ?>
                    <p class="error-message">⚠ <?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit" class="submit-btn">Register Student</button>
        </form>
    </div>

</body>

</html>