<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\FormValidator;

$validator = new FormValidator();
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';

if (!$submitted) {
    header('Location: register.php');
    exit;
}

$data = $_POST;

// Cast age to int for validation
$input = [
    'name'  => isset($data['name'])  ? trim((string) $data['name'])  : '',
    'email' => isset($data['email']) ? trim((string) $data['email']) : '',
    'age'   => isset($data['age'])   ? (int) $data['age']            : 0,
];

$errors = $validator->validateAll($input);

if (!empty($errors)) {
    // Redirect back with errors preserved in session
    session_start();
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = [
        'name'  => $input['name'],
        'email' => $input['email'],
        'age'   => (string) $input['age'],
    ];
    header('Location: register.php');
    exit;
}

// Validation passed — show confirmation
$safeName  = htmlspecialchars($input['name'],  ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($input['email'], ENT_QUOTES, 'UTF-8');
$safeAge   = htmlspecialchars((string) $input['age'], ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful — ICS2312</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: #fff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 2.5rem; width: 100%; max-width: 480px; text-align: center; }
        .icon { font-size: 3rem; margin-bottom: 1rem; }
        h1 { font-size: 1.6rem; color: #276749; margin-bottom: 0.5rem; }
        p.subtitle { color: #718096; font-size: 0.9rem; margin-bottom: 2rem; }
        table { width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 2rem; }
        th, td { padding: 0.65rem 0.9rem; border-bottom: 1px solid #e2e8f0; font-size: 0.95rem; }
        th { color: #718096; font-weight: 600; width: 35%; }
        td { color: #2d3748; font-weight: 500; }
        a { display: inline-block; padding: 0.65rem 1.5rem; background: #3182ce; color: #fff; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        a:hover { background: #2b6cb0; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">✅</div>
        <h1>Registration Successful</h1>
        <p class="subtitle">Your details have been received.</p>

        <table>
            <tr><th>Name</th><td><?= $safeName ?></td></tr>
            <tr><th>Email</th><td><?= $safeEmail ?></td></tr>
            <tr><th>Age</th><td><?= $safeAge ?></td></tr>
        </table>

        <a href="register.php">Register Another Student</a>
    </div>
</body>
</html>
