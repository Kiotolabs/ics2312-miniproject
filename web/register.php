<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\FormValidator;

$validator = new FormValidator();
$old = ['name' => '', 'email' => '', 'age' => ''];
$errors = [];

// If redirected back from process.php with session errors
session_start();
if (!empty($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    $old    = $_SESSION['old'] ?? $old;
    unset($_SESSION['errors'], $_SESSION['old']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration — ICS2312</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 2.5rem; width: 100%; max-width: 480px; }
        h1 { font-size: 1.6rem; color: #1a202c; margin-bottom: 0.4rem; }
        .subtitle { color: #718096; font-size: 0.9rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.4rem; }
        label { display: block; font-size: 0.875rem; font-weight: 600; color: #2d3748; margin-bottom: 0.4rem; }
        input { width: 100%; padding: 0.65rem 0.9rem; border: 1.5px solid #cbd5e0; border-radius: 6px; font-size: 1rem; color: #2d3748; transition: border-color 0.2s; }
        input:focus { outline: none; border-color: #4299e1; box-shadow: 0 0 0 3px rgba(66,153,225,0.2); }
        input.error { border-color: #fc8181; }
        .error-msg { color: #e53e3e; font-size: 0.82rem; margin-top: 0.35rem; }
        button[type="submit"] { width: 100%; padding: 0.75rem; background: #3182ce; color: #fff; font-size: 1rem; font-weight: 600; border: none; border-radius: 6px; cursor: pointer; transition: background 0.2s; }
        button[type="submit"]:hover { background: #2b6cb0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Student Registration</h1>
        <p class="subtitle">ICS/ECE 2312 — Structured Programming in PHP</p>

        <form action="process.php" method="post" novalidate>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>"
                       class="<?= isset($errors['name']) ? 'error' : '' ?>"
                       placeholder="e.g. Grace Wanjiku">
                <?php if (isset($errors['name'])): ?>
                    <p class="error-msg"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
                       class="<?= isset($errors['email']) ? 'error' : '' ?>"
                       placeholder="e.g. grace@students.jkuat.ac.ke">
                <?php if (isset($errors['email'])): ?>
                    <p class="error-msg"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" min="18" max="100"
                       value="<?= htmlspecialchars($old['age'], ENT_QUOTES, 'UTF-8') ?>"
                       class="<?= isset($errors['age']) ? 'error' : '' ?>"
                       placeholder="Must be between 18 and 100">
                <?php if (isset($errors['age'])): ?>
                    <p class="error-msg"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
            </div>

            <button type="submit">Register</button>

        </form>
    </div>
</body>
</html>
