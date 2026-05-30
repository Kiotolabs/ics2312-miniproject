<?php

declare(strict_types=1);

/**
 * ICS 2371 — Mini-Project: Phase 3 — Form Processor
 *
 * Receives POST data from register.php, validates it server-side,
 * and either shows a success confirmation or redirects back with errors.
 *
 * Security: all output is escaped with htmlspecialchars() before rendering.
 */

require_once __DIR__ . '/../src/FormValidator.php';

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php', true, 303);
    exit;
}

$validator = new FormValidator();

$name  = trim($_POST['name']  ?? '');
$email = trim($_POST['email'] ?? '');
$age   = (int) ($_POST['age'] ?? 0);

$errors = $validator->validateAll([
    'name'  => $name,
    'email' => $email,
    'age'   => $age,
]);

// If validation fails, redirect back to the form
if (!empty($errors)) {
    header('Location: register.php', true, 303);
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful — ICS/ECE 2312</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 540px; margin: 60px auto;
               padding: 0 20px; color: #1F3864; }
        h1   { color: #1F3864; border-bottom: 3px solid #2E75B6; padding-bottom: 8px; }
        .card { background: #EBF3FB; border-left: 5px solid #2E75B6;
                padding: 20px 24px; border-radius: 4px; margin-top: 24px; }
        .card p { margin: 8px 0; font-size: 1.05em; }
        a { color: #2E75B6; }
    </style>
</head>
<body>

<h1>Registration Successful</h1>

<div class="card">
    <p><strong>Name:</strong> <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Age:</strong> <?= htmlspecialchars((string)$age, ENT_QUOTES, 'UTF-8') ?></p>
</div>

<p style="margin-top:24px;"><a href="register.php">← Register another student</a></p>

</body>
</html>
