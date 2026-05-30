<?php

declare(strict_types=1);

/**
 * ICS 2371 — Mini-Project: Phase 3 — Registration Form
 *
 * Renders the student registration form and shows field-level validation
 * feedback when the form is submitted with errors.
 */

require_once __DIR__ . '/../src/FormValidator.php';

$errors = [];
$old    = ['name' => '', 'email' => '', 'age' => ''];

// Re-populate fields and show errors if we were redirected back with errors
// (or handle inline POST — process.php redirects back here on failure)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validator = new FormValidator();

    $old['name']  = $_POST['name']  ?? '';
    $old['email'] = $_POST['email'] ?? '';
    $old['age']   = $_POST['age']   ?? '';

    $errors = $validator->validateAll([
        'name'  => $old['name'],
        'email' => $old['email'],
        'age'   => (int) $old['age'],
    ]);

    // If all valid, forward to process.php
    if (empty($errors)) {
        header('Location: process.php', true, 303);
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration — ICS/ECE 2312</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 540px; margin: 60px auto; padding: 0 20px; color: #1F3864; }
        h1   { color: #1F3864; border-bottom: 3px solid #2E75B6; padding-bottom: 8px; }
        label { display: block; margin-top: 18px; font-weight: bold; font-size: 0.95em; }
        input { width: 100%; padding: 9px 12px; margin-top: 5px; border: 1px solid #ccc;
                border-radius: 4px; box-sizing: border-box; font-size: 1em; }
        input.error { border-color: #B91C1C; }
        .error-msg  { color: #B91C1C; font-size: 0.875em; margin-top: 4px; }
        button { margin-top: 28px; width: 100%; padding: 11px; background: #2E75B6;
                 color: white; border: none; border-radius: 4px; font-size: 1em;
                 cursor: pointer; }
        button:hover { background: #1F3864; }
    </style>
</head>
<body>

<h1>Student Registration</h1>
<p>ICS/ECE 2312 — Structured Programming in PHP</p>

<form method="POST" action="register.php">

    <!-- Name field -->
    <label for="name">Full Name</label>
    <input type="text"
           id="name"
           name="name"
           value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>"
           class="<?= isset($errors['name']) ? 'error' : '' ?>"
           placeholder="e.g. Grace Wanjiku">
    <?php if (isset($errors['name'])): ?>
        <p class="error-msg"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <!-- Email field -->
    <label for="email">Email Address</label>
    <input type="email"
           id="email"
           name="email"
           value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
           class="<?= isset($errors['email']) ? 'error' : '' ?>"
           placeholder="e.g. grace@students.jkuat.ac.ke">
    <?php if (isset($errors['email'])): ?>
        <p class="error-msg"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <!-- Age field -->
    <label for="age">Age</label>
    <input type="number"
           id="age"
           name="age"
           value="<?= htmlspecialchars($old['age'], ENT_QUOTES, 'UTF-8') ?>"
           class="<?= isset($errors['age']) ? 'error' : '' ?>"
           placeholder="18 – 100"
           min="18"
           max="100">
    <?php if (isset($errors['age'])): ?>
        <p class="error-msg"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <button type="submit">Register</button>

</form>

</body>
</html>
